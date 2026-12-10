<?php

namespace App\Services;

use App\Models\PushSubscription;
use Minishlink\WebPush\Subscription;
use Minishlink\WebPush\WebPush;

class PushNotificationService
{
    private function createWebPush(): WebPush
    {
        return new WebPush([
            'VAPID' => [
                'subject' => config('services.webpush.subject'),
                'publicKey' => config('services.webpush.public_key'),
                'privateKey' => config('services.webpush.private_key'),
            ],
        ]);
    }

    public function sendToAdmin(string $title, string $body, array $data = []): void
    {
        $subscriptions = PushSubscription::where('recipient_type', 'admin')->get();

        $this->send($subscriptions, $title, $body, $data);
    }

    public function sendToReporter(int $reportId, string $title, string $body, array $data = []): void
    {
        $subscriptions = PushSubscription::where('recipient_type', 'reporter')
            ->where('report_id', $reportId)
            ->get();

        $this->send($subscriptions, $title, $body, $data);
    }

    private function send($subscriptions, string $title, string $body, array $data = []): void
    {
        if ($subscriptions->isEmpty()) {
            return;
        }

        $webPush = $this->createWebPush();

        $payload = json_encode([
            'title' => $title,
            'body' => $body,
            'data' => $data,
        ]);

        foreach ($subscriptions as $subscription) {
            $webPush->queueNotification(
                Subscription::create([
                    'endpoint' => $subscription->endpoint,
                    'publicKey' => $subscription->public_key,
                    'authToken' => $subscription->auth_token,
                    'contentEncoding' => $subscription->content_encoding,
                ]),
                $payload
            );
        }

        foreach ($webPush->flush() as $report) {
            if ($report->isSubscriptionExpired()) {
                PushSubscription::where('endpoint', $report->getEndpoint())->delete();
            }
        }
    }
}
