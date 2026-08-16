<?php
namespace App\Controllers;

use App\Models\Product;
use App\Models\ShopOrder;
use App\Models\ShopOrderItem;
use App\Models\Branch;

class ShopController extends Controller
{
    // Каталог товаров
    public function catalog()
    {
        $branchId = $_GET['branch'] ?? $_SESSION['selected_branch'] ?? null;
        $productModel = new Product();
        $branchModel = new Branch();

        if ($branchId) {
            $products = $productModel->getByBranch($branchId);
        } else {
            $products = $productModel->all(['is_active' => 1]);
        }

        $branches = $branchModel->all(['is_active' => 1]);

        $this->render('public/shop', [
            'products' => $products,
            'branches' => $branches,
            'selected_branch' => $branchId,
            'title' => 'Магазин автозапчастей'
        ]);
    }

    // Карточка товара
    public function product($id)
    {
        $productModel = new Product();
        $product = $productModel->find($id);
        if (!$product || !$product['is_active']) {
            http_response_code(404);
            echo 'Товар не найден';
            exit;
        }

        // Связанные товары (по филиалу)
        $related = $productModel->all(['branch_id' => $product['branch_id'], 'is_active' => 1], 'RAND() LIMIT 4');

        $this->render('public/product', [
            'product' => $product,
            'related' => $related,
            'title' => $product['name']
        ]);
    }

    // Корзина (сессионная)
    public function cart()
    {
        $cart = $_SESSION['cart'] ?? [];
        $items = [];
        $total = 0;
        $productModel = new Product();

        if (!empty($cart)) {
            $ids = array_keys($cart);
            $placeholders = implode(',', array_fill(0, count($ids), '?'));
            $stmt = $productModel->db->prepare("SELECT * FROM products WHERE id IN ($placeholders) AND is_active = 1");
            $stmt->execute($ids);
            $products = $stmt->fetchAll();
            foreach ($products as $p) {
                $quantity = $cart[$p['id']] ?? 0;
                if ($quantity > 0) {
                    $items[] = [
                        'product' => $p,
                        'quantity' => $quantity,
                        'subtotal' => $p['price'] * $quantity
                    ];
                    $total += $p['price'] * $quantity;
                }
            }
        }

        $this->render('public/cart', [
            'items' => $items,
            'total' => $total,
            'title' => 'Корзина'
        ]);
    }

    // Добавление в корзину (AJAX)
    public function addToCart()
    {
        $productId = $_POST['product_id'] ?? 0;
        $quantity = (int)($_POST['quantity'] ?? 1);
        if ($productId <= 0 || $quantity <= 0) {
            $this->json(['success' => false, 'error' => 'Неверные данные']);
        }

        if (!isset($_SESSION['cart'])) {
            $_SESSION['cart'] = [];
        }
        if (isset($_SESSION['cart'][$productId])) {
            $_SESSION['cart'][$productId] += $quantity;
        } else {
            $_SESSION['cart'][$productId] = $quantity;
        }
        $this->json(['success' => true, 'cart_count' => array_sum($_SESSION['cart'])]);
    }

    // Обновление корзины (AJAX)
    public function updateCart()
    {
        $productId = $_POST['product_id'] ?? 0;
        $quantity = (int)($_POST['quantity'] ?? 0);
        if ($productId <= 0) {
            $this->json(['success' => false]);
        }
        if ($quantity <= 0) {
            unset($_SESSION['cart'][$productId]);
        } else {
            $_SESSION['cart'][$productId] = $quantity;
        }
        $this->json(['success' => true, 'cart_count' => array_sum($_SESSION['cart'])]);
    }

    // Оформление заказа
    public function checkout()
    {
        $this->requireAuth();
        $userId = $_SESSION['user_id'];

        $cart = $_SESSION['cart'] ?? [];
        if (empty($cart)) {
            $this->redirect('/shop');
        }

        // Получаем данные товаров
        $productModel = new Product();
        $ids = array_keys($cart);
        $placeholders = implode(',', array_fill(0, count($ids), '?'));
        $stmt = $productModel->db->prepare("SELECT * FROM products WHERE id IN ($placeholders) AND is_active = 1");
        $stmt->execute($ids);
        $products = $stmt->fetchAll();

        // Проверяем наличие и вычисляем общую сумму
        $items = [];
        $total = 0;
        $branchId = null;
        foreach ($products as $p) {
            $qty = $cart[$p['id']];
            if ($p['stock'] < $qty) {
                $_SESSION['checkout_error'] = "Недостаточно товара: {$p['name']} (в наличии {$p['stock']})";
                $this->redirect('/cart');
            }
            $items[] = ['product' => $p, 'quantity' => $qty];
            $total += $p['price'] * $qty;
            $branchId = $p['branch_id']; // предполагаем, что все товары из одного филиала
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Сохраняем заказ
            $deliveryType = $_POST['delivery_type'] ?? 'pickup';
            $address = $_POST['address'] ?? '';

            $shopOrderModel = new ShopOrder();
            $orderId = $shopOrderModel->insert([
                'user_id' => $userId,
                'branch_id' => $branchId,
                'delivery_type' => $deliveryType,
                'status' => 'new',
                'total' => $total,
                'address' => $address // добавить столбец в БД
            ]);

            if ($orderId) {
                $itemModel = new ShopOrderItem();
                foreach ($items as $item) {
                    $itemModel->insert([
                        'shop_order_id' => $orderId,
                        'product_id' => $item['product']['id'],
                        'quantity' => $item['quantity'],
                        'price' => $item['product']['price']
                    ]);
                    // Уменьшаем остаток
                    $productModel->update($item['product']['id'], [
                        'stock' => $item['product']['stock'] - $item['quantity']
                    ]);
                }

                // Очищаем корзину
                unset($_SESSION['cart']);

                // Отправляем уведомление клиенту
                $this->notifyOrder($orderId, $userId);

                // Перенаправляем на страницу успеха
                $this->redirect('/shop/order/' . $orderId);
            } else {
                $_SESSION['checkout_error'] = 'Ошибка оформления заказа';
            }
        }

        $this->render('public/checkout', [
            'items' => $items,
            'total' => $total,
            'branch_id' => $branchId,
            'title' => 'Оформление заказа'
        ]);
    }

    // Страница заказа (после оформления)
    public function order($id)
    {
        $this->requireAuth();
        $userId = $_SESSION['user_id'];
        $orderModel = new ShopOrder();
        $order = $orderModel->find($id);
        if (!$order || $order['user_id'] != $userId) {
            http_response_code(404);
            echo 'Заказ не найден';
            exit;
        }
        $items = $orderModel->getItems($id);

        $this->render('public/order_success', [
            'order' => $order,
            'items' => $items,
            'title' => 'Заказ оформлен'
        ]);
    }

    private function notifyOrder($orderId, $userId)
    {
        $userModel = new \App\Models\User();
        $user = $userModel->find($userId);
        if ($user) {
            $emailSender = new \App\Helpers\EmailSender();
            $subject = 'Ваш заказ #' . $orderId . ' оформлен';
            $body = "Заказ успешно оформлен. С вами свяжутся для подтверждения.";
            $emailSender->send($user['email'], $subject, $body);
        }
    }
}