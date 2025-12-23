<?php

declare(strict_types=1);

namespace app\controller;

use app\BaseController;

class DashboardController extends BaseController
{
    public function stats(): array
    {
        return $this->success([
            'articles' => 128,
            'pendingComments' => 5,
            'todayPV' => 2456,
            'adminTodos' => 3,
            'chartPlaceholder' => true,
        ], 'Dashboard statistics sample');
    }
}
