<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Session;
use App\Exceptions\ForbiddenException;
use App\Exceptions\InvalidImageException;
use App\Exceptions\NotFoundException;
use App\Models\CategoryModel;
use App\Models\EventModel;
use App\Models\TicketModel;
use App\Models\UserModel;
use App\Services\ImageUploader;
use App\Tickets\TicketFactory;
use DateTime;

class EventController extends Controller
{
    private EventModel $events;
    private CategoryModel $categories;
    private TicketModel $tickets;
    private ImageUploader $uploader;

    public function __construct()
    {
        parent::__construct();
        $this->events = new EventModel();
        $this->categories = new CategoryModel();
        $this->tickets = new TicketModel();
        $this->uploader = new ImageUploader(__DIR__ . '/../../public/uploads');
    }

    /**
     * Lista publica: evenimentele aprobate care urmeaza.
     */
    public function index(): void
    {
        $this->render('events/index', [
            'title' => 'Evenimente',
            'events' => $this->events->findUpcoming(),
        ]);
    }

    public function show(): void
    {
        $event = $this->findEventOrFail($this->queryInt('id'));

        if (!$this->canView($event)) {
            throw new NotFoundException('Evenimentul căutat nu există.');
        }

        $this->render('events/show', [
            'title' => $event['title'],
            'event' => $event,
            'isPast' => strtotime($event['event_date']) < time(),
            'ticketOptions' => TicketFactory::all((float) $event['base_price']),
        ]);
    }

    /**
     * Evenimentele organizatorului logat, indiferent de status.
     */
    public function mine(): void
    {
        $user = $this->requireRole(UserModel::ROLE_ORGANIZER);

        $this->render('events/mine', [
            'title' => 'Evenimentele mele',
            'events' => $this->events->findByOrganizer($user['id']),
        ]);
    }

        /**
     * Lista de participanti si vanzarile pe tipuri de bilet, pentru organizatorul evenimentului.
     */
    public function participants(): void
    {
        $event = $this->findOwnedEvent($this->queryInt('id'));

        $this->render('events/participants', [
            'title' => 'Participanți: ' . $event['title'],
            'event' => $event,
            'participants' => $this->tickets->findActiveByEvent($event['id']),
            'summary' => $this->tickets->summaryByEvent($event['id']),
            'ticketTypes' => TicketFactory::all((float) $event['base_price']),
        ]);
    }

    public function create(): void
    {
        $user = $this->requireRole(UserModel::ROLE_ORGANIZER);

        $errors = [];
        $old = $this->emptyForm();

        if ($this->isPost()) {
            $old = $this->readForm();
            $errors = $this->validate($old);

            if ($errors === []) {
                try {
                    $old['image'] = $this->uploader->upload($_FILES['image'] ?? []);
                    $eventId = $this->events->create($old, $user['id']);

                    Session::flash('success', 'Evenimentul a fost trimis spre aprobare.');
                    $this->redirect('events', 'show', ['id' => $eventId]);
                } catch (InvalidImageException $e) {
                    $errors['image'] = $e->getMessage();
                }
            }
        }

        $this->render('events/form', [
            'title' => 'Eveniment nou',
            'errors' => $errors,
            'old' => $old,
            'categories' => $this->categories->findAll(),
            'isEdit' => false,
        ]);
    }

    public function edit(): void
    {
        $event = $this->findOwnedEvent($this->queryInt('id'));

        $errors = [];
        $old = $this->formFromEvent($event);

        if ($this->isPost()) {
            $old = $this->readForm() + ['image' => $event['image']];
            $errors = $this->validate($old);

            if ($errors === []) {
                try {
                    $old['image'] = $this->replaceImageIfUploaded($event['image']);
                    $this->events->update($event['id'], $old);

                    Session::flash('success', 'Evenimentul a fost actualizat și trimis din nou spre aprobare.');
                    $this->redirect('events', 'show', ['id' => $event['id']]);
                } catch (InvalidImageException $e) {
                    $errors['image'] = $e->getMessage();
                }
            }
        }

        $this->render('events/form', [
            'title' => 'Editează evenimentul',
            'errors' => $errors,
            'old' => $old,
            'categories' => $this->categories->findAll(),
            'isEdit' => true,
            'eventId' => $event['id'],
        ]);
    }

    public function delete(): void
    {
        $this->requirePost();
        $event = $this->findOwnedEvent($this->queryInt('id'));

        if ((int) $event['tickets_sold'] > 0) {
            Session::flash('error', 'Nu poți șterge un eveniment pentru care s-au vândut bilete.');
            $this->redirect('events', 'mine');
        }

        $this->events->delete($event['id']);
        $this->uploader->delete($event['image']);

        Session::flash('success', 'Evenimentul a fost șters.');
        $this->redirect('events', 'mine');
    }

    private function findEventOrFail(int $id): array
    {
        $event = $this->events->findById($id);

        if ($event === null) {
            throw new NotFoundException('Evenimentul căutat nu există.');
        }

        return $event;
    }

    /**
     * Evenimentul cerut, doar daca apartine organizatorului logat.
     */
    private function findOwnedEvent(int $id): array
    {
        $user = $this->requireRole(UserModel::ROLE_ORGANIZER);
        $event = $this->findEventOrFail($id);

        if ((int) $event['organizer_id'] !== $user['id']) {
            throw new ForbiddenException('Poți modifica doar evenimentele create de tine.');
        }

        return $event;
    }

    /**
     * Evenimentele aprobate le vede oricine; celelalte doar organizatorul lor si adminul.
     */
    private function canView(array $event): bool
    {
        if ($event['status'] === EventModel::STATUS_APPROVED) {
            return true;
        }

        $user = Session::user();

        return $user !== null
            && ($user['role'] === UserModel::ROLE_ADMIN || $user['id'] === (int) $event['organizer_id']);
    }

    private function replaceImageIfUploaded(string $currentImage): string
    {
        $file = $_FILES['image'] ?? [];

        if (($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
            return $currentImage;
        }

        $newImage = $this->uploader->upload($file);
        $this->uploader->delete($currentImage);

        return $newImage;
    }

    private function emptyForm(): array
    {
        return [
            'title' => '',
            'category_id' => '',
            'description' => '',
            'location' => '',
            'city' => '',
            'event_date' => '',
            'capacity' => '',
            'base_price' => '',
        ];
    }

    private function readForm(): array
    {
        return [
            'title' => $this->input('title'),
            'category_id' => $this->input('category_id'),
            'description' => $this->input('description'),
            'location' => $this->input('location'),
            'city' => $this->input('city'),
            'event_date' => $this->input('event_date'),
            'capacity' => $this->input('capacity'),
            'base_price' => $this->input('base_price'),
        ];
    }

    private function formFromEvent(array $event): array
    {
        return [
            'title' => $event['title'],
            'category_id' => (string) $event['category_id'],
            'description' => $event['description'],
            'location' => $event['location'],
            'city' => $event['city'],
            'event_date' => date('Y-m-d\TH:i', strtotime($event['event_date'])),
            'capacity' => (string) $event['capacity'],
            'base_price' => $event['base_price'],
            'image' => $event['image'],
        ];
    }

    /**
     * Returneaza erorile gasite, sub forma camp => mesaj. Array gol = date valide.
     */
    private function validate(array $data): array
    {
        $errors = [];

        $titleLength = mb_strlen($data['title']);
        if ($titleLength < 3 || $titleLength > 150) {
            $errors['title'] = 'Titlul trebuie să aibă între 3 și 150 de caractere.';
        }

        if (!ctype_digit($data['category_id']) || !$this->categories->exists((int) $data['category_id'])) {
            $errors['category_id'] = 'Alege o categorie.';
        }

        if (mb_strlen($data['description']) < 20) {
            $errors['description'] = 'Descrierea trebuie să aibă cel puțin 20 de caractere.';
        }

        if ($data['location'] === '' || mb_strlen($data['location']) > 150) {
            $errors['location'] = 'Completează locația (maximum 150 de caractere).';
        }

        if ($data['city'] === '' || mb_strlen($data['city']) > 80) {
            $errors['city'] = 'Completează orașul (maximum 80 de caractere).';
        }

        $date = DateTime::createFromFormat('Y-m-d\TH:i', $data['event_date']);
        if ($date === false) {
            $errors['event_date'] = 'Alege data și ora evenimentului.';
        } elseif ($date <= new DateTime()) {
            $errors['event_date'] = 'Data evenimentului trebuie să fie în viitor.';
        }

        if (!ctype_digit($data['capacity']) || (int) $data['capacity'] < 1 || (int) $data['capacity'] > 100000) {
            $errors['capacity'] = 'Capacitatea trebuie să fie un număr între 1 și 100.000.';
        }

        if (!is_numeric($data['base_price']) || (float) $data['base_price'] < 0 || (float) $data['base_price'] > 10000) {
            $errors['base_price'] = 'Prețul trebuie să fie între 0 și 10.000 lei.';
        }

        return $errors;
    }
}