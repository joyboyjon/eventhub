<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Models\EventModel;

class HomeController extends Controller
{
    private const UPCOMING_LIMIT = 6;

    public function index(): void
    {
        $events = new EventModel();

        $this->render('home/index', [
            'title' => 'Acasă',
            'events' => $events->findUpcoming(self::UPCOMING_LIMIT),
        ]);
    }
}