<?php
namespace App\Services;

use App\Models\Notification;

class CustomFirebaseServive
{
    public function send($vendor_id,$userId= null, $title, $message, $type = null, $relatedId = null, $relatedType = null,$screen=null)
    {
        return Notification::create([
            'vendor_id'      => $vendor_id,
            'user_id'      => $userId,
            'title'        => $title,
            'message'      => $message,
            'type'         => $type,
            'related_id'   => $relatedId,
            'related_type' => $relatedType,
            'screen'=>$screen,
        ]);
    }
}