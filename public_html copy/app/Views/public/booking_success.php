<div class="booking-page">
    <div class="container" style="max-width:720px; margin:0 auto; padding:20px;">
        <div class="card p-8 text-center">
            <div class="text-brand text-6xl mb-4">✅</div>
            <h1 class="font-display text-2xl font-bold">Заявка отправлена!</h1>
            <p class="text-steel mt-2">Номер заявки: <strong>#<?= $request_id ?></strong></p>
            <p class="text-steel mt-2">Менеджер RemZona10 свяжется с вами для подтверждения в течение 15 минут (в рабочее время).</p>
            <div class="mt-6 flex flex-wrap gap-3 justify-center">
                <a href="/account/request/<?= $request_id ?>" class="btn btn-red">Перейти к деталям</a>
                <a href="/" class="btn btn-outline">На главную</a>
            </div>
        </div>
    </div>
</div>