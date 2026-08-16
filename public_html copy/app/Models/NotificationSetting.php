<?php
namespace App\Models;

class NotificationSetting extends Model
{
    protected $table = 'notification_settings';

    public function getAll()
    {
        $stmt = $this->db->query("SELECT * FROM notification_settings");
        return $stmt->fetchAll();
    }

    public function updateByEvent($eventType, $data)
    {
        $stmt = $this->db->prepare("UPDATE notification_settings 
                                    SET channels = ?, email_template = ?, sms_template = ? 
                                    WHERE event_type = ?");
        return $stmt->execute([$data['channels'], $data['email_template'], $data['sms_template'], $eventType]);
    }
}