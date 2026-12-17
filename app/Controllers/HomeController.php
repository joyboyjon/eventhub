<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Models\EventModel;

class HomeController extends Controller
{
    private const UPCOMING_LIMIT = 6;
    private const CAROUSEL_LIMIT = 5;

    public function index(): void
    {
        $events = (new EventModel())->findUpcoming(self::UPCOMING_LIMIT);

        $this->render('home/index', [
            'title' => 'Acasă',
            'events' => $events,
            'featured' => array_slice($events, 0, self::CAROUSEL_LIMIT),
        ]);
    }
}