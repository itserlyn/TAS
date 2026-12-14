<?php
/**
 * Handles the teacher section creation form and its submission.
 */

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Request;
use App\Core\Response;
use App\Core\Session;
use App\Services\SectionService;

final class SectionController extends Controller
{
    public function __construct(private SectionService $sections)
    {
    }

    public function createForm(): Response
    {
        return $this->render('teacher/section-form', [
            'pageTitle' => 'Create section',
            'activePage' => 'sections',
            'errors' => Session::flashed('errors', []),
        ], 'layouts/teacher');
    }

    public function store(Request $request): Response
    {
        $input = [];
        foreach (['grade_level', 'section_name', 'subject', 'day_of_week', 'start_time', 'end_time'] as $field) {
            $input[$field] = $request->input($field);
        }

        $result = $this->sections->create((int) Auth::user()['id'], $input);
        $errors = $result['errors'];

        if ($errors !== []) {
            $oldInput = [];
            foreach ($input as $field => $value) {
                $oldInput[$field] = is_string($value) ? trim($value) : '';
            }

            if (isset($errors['_form'])) {
                Session::flash('messages', [
                    ['type' => 'danger', 'text' => $errors['_form'][0]],
                ]);
                unset($errors['_form']);
            }
            Session::flash('errors', $errors);
            Session::flash('old', $oldInput);

            return $this->redirect('/teacher/sections/create');
        }

        Session::flash('messages', [
            ['type' => 'success', 'text' => 'Section created successfully.'],
        ]);

        return $this->redirect('/teacher/dashboard');
    }
}
