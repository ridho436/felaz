<?php

use Illuminate\Support\Facades\Broadcast;
use Illuminate\Support\Facades\DB;

Broadcast::channel('chat.{reportId}', function ($user, $reportId) {
    $session = request()->session();

    if (!ctype_digit((string) $reportId)) {
        return false;
    }

    $report = DB::table('reports')
        ->where('id', $reportId)
        ->first();

    if (!$report) {
        return false;
    }

    $staffId = $session->get('staff_id');

    if ($staffId !== null) {
        return DB::table('staff')
            ->where('id', $staffId)
            ->exists();
    }

    $reportAccessId = $session->get('report_access_id');

    return $reportAccessId !== null
        && (string) $reportAccessId === (string) $report->id
        && $report->access_revoked_at === null
        && $report->access_expires_at !== null
        && now()->lt($report->access_expires_at);
});

Broadcast::channel('App.Models.User.{id}', function ($user, $id) {
    return $user !== null && (int) $user->id === (int) $id;
});