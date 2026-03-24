<?php

declare(strict_types=1);

namespace App\Http\Controllers\Notification;

use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;
class NotificationController extends Controller
{
    public function index(): JsonResponse
    {
        return $this->sendResponse(data: [
            'notifications' => auth()->user()->unreadNotifications()->get(),
        ]);
    }

    public function count(): JsonResponse
    {
        return $this->sendResponse(data: [
            'countNotifications' => auth()->user()->unreadNotifications()->count(),
        ]);
    }

    public function read(): JsonResponse
    {
        auth()->user()->unreadNotifications->markAsRead();
        return $this->sendResponse();
    }

    public function show(string $notification)
    {
        auth()->user()->unreadNotifications->where('id', $notification)->markAsRead();
        return $this->sendResponse();
    }
}
