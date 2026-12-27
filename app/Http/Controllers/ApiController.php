<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Core\Controller;
use App\Core\Request;
use App\Core\Response;
use App\Services\BookingService;
use App\Services\PetService;

final class ApiController extends Controller
{
    public function breeds(Request $request): Response
    {
        $typeId = $request->int('type_id', 0) ?: null;

        return Response::json([
            'items' => array_map(static fn (array $row): array => [
                'id' => (int) $row['id'],
                'name' => (string) $row['name_fa'],
                'type_id' => (int) $row['pet_type_id'],
            ], (new PetService($this->app))->breeds($typeId)),
        ]);
    }

    public function slots(Request $request): Response
    {
        $doctorId = $request->int('doctor_id', 0);
        $visitTypeId = $request->int('visit_type_id', 0);
        $date = parse_date_input($request->string('date'));

        if ($doctorId === 0 || $visitTypeId === 0 || $date === null) {
            return Response::json(['items' => []]);
        }

        $slots = (new BookingService($this->app->db(), $this->app->settings()))->availableSlots($doctorId, $date, $visitTypeId);

        return Response::json(['items' => array_map(static fn (array $slot): array => [
            'start' => $slot['start'],
            'label' => $slot['label'],
        ], $slots)]);
    }
}
