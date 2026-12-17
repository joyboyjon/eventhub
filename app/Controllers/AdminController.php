<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Session;
use App\Exceptions\NotFoundException;
use App\Models\EventModel;
use App\Models\UserModel;

/**
 * Actiunile administratorului: aprobarea si respingerea evenimentelor.
 */
class AdminController extends Controller
{
    private EventModel $events;

    public function __construct()
    {
        parent::__construct();
        $this->requireRole(UserModel::ROLE_ADMIN);
        $this->events = new EventModel();
    }

    public function pending(): void
    {
        $this->render('admin/pending', [
            'title' => 'Evenimente de aprobat',
            'events' => $this->events->findPending(),
        ]);
    }

    public function approve(): void
    {
        $this->requirePost();
        $event = $this->findPendingEvent($this->queryInt('id'));

        $this->events->approve($event['id']);

        Session::flash('success', 'Evenimentul „' . $event['title'] . '” a fost aprobat.');
        $this->redirect('admin', 'pending');
    }

    public function reject(): void
    {
        $this->requirePost();
        $event = $this->findPendingEvent($this->queryInt('id'));
        $reason = $this->input('reason');

        if ($reason === '' || mb_strlen($reason) > 255) {
            Session::flash('error', 'Scrie motivul respingerii (maximum 255 de caractere).');
            $this->redirect('admin', 'pending');
        }

        $this->events->reject($event['id'], $reason);

        Session::flash('success', 'Evenimentul „' . $event['title'] . '” a fost respins.');
        $this->redirect('admin', 'pending');
    }

    private function findPendingEvent(int $id): array
    {
        $event = $this->events->findById($id);

        if ($event === null || $event['status'] !== EventModel::STATUS_PENDING) {
            throw new NotFoundException('Evenimentul nu există sau a fost deja procesat.');
        }

        return $event;
    }
}