<?php

namespace App\Notifications;

use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

/** رابط إعادة تعيين كلمة المرور بالعربي، صالح 30 دقيقة ولمرة وحدة */
class ResetPasswordAr extends Notification
{
    public function __construct(public string $token) {}

    public function via($notifiable): array
    {
        return ['mail'];
    }

    public function toMail($notifiable): MailMessage
    {
        $url = route('password.reset', ['token' => $this->token, 'email' => $notifiable->getEmailForPasswordReset()]);

        return (new MailMessage)
            ->subject('إعادة تعيين كلمة المرور · غني أكاديمي')
            ->greeting('أهلا '.$notifiable->name)
            ->line('وصلنا طلب لإعادة تعيين كلمة مرور حسابك بغني أكاديمي.')
            ->action('تعيين كلمة مرور جديدة', $url)
            ->line('الرابط صالح لمدة 30 دقيقة، ويشتغل مرة وحدة بس.')
            ->line('إذا ما طلبت هذا، تجاهل الرسالة. كلمة مرورك ما تتغير.')
            ->salutation('فريق غني أكاديمي');
    }
}
