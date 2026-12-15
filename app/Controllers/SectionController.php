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
use App\Core\View;
use App\Services\SectionService;

final class SectionController extends Controller
{
    public function __construct(private SectionService $sections)
    {
    }

    public function createForm(): Response
    {
        return $this->sectionForm([], 'Create section');
    }

    public function store(Request $request): Response
    {
        $input = [];
        foreach (['grade_level', 'section_name', 'subject', 'start_date', 'end_date', 'start_time', 'end_time'] as $field) {
            $input[$field] = $request->input($field);
        }
        $input['day_of_week'] = $request->input('day_of_week', []);

        $result = $this->sections->create((int) Auth::user()['id'], $input);
        $errors = $result['errors'];

        if ($errors !== []) {
            $oldInput = $this->oldInput($input);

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

    public function editForm(Request $request): Response
    {
        $teacherId = (int) Auth::user()['id'];
        $sectionId = $this->routeId($request);
        $section = $sectionId === null ? null : $this->sections->getSection($teacherId, $sectionId);
        if ($section === null) {
            return $this->notFound('Section not found');
        }

        return $this->sectionForm($section, 'Edit section');
    }

    public function update(Request $request): Response
    {
        $teacherId = (int) Auth::user()['id'];
        $sectionId = $this->routeId($request);
        if ($sectionId === null || $this->sections->getSection($teacherId, $sectionId) === null) {
            return $this->notFound('Section not found');
        }

        $input = [];
        foreach (['grade_level', 'section_name', 'subject', 'start_date', 'end_date', 'start_time', 'end_time'] as $field) {
            $input[$field] = $request->input($field);
        }
        $input['day_of_week'] = $request->input('day_of_week', []);

        $result = $this->sections->update($teacherId, $sectionId, $input);
        if ($result['errors'] !== []) {
            $oldInput = $this->oldInput($input);
            if (isset($result['errors']['_form'])) {
                Session::flash('messages', [
                    ['type' => 'danger', 'text' => $result['errors']['_form'][0]],
                ]);
                unset($result['errors']['_form']);
            }
            Session::flash('errors', $result['errors']);
            Session::flash('old', $oldInput);

            return $this->redirect('/teacher/sections/' . $sectionId . '/edit');
        }

        Session::flash('messages', [
            ['type' => 'success', 'text' => 'Section updated successfully.'],
        ]);

        return $this->redirect('/teacher/sections/' . $sectionId);
    }

    private function sectionForm(array $section, string $title): Response
    {
        return $this->render('teacher/section-form', [
            'pageTitle' => $title,
            'activePage' => 'sections',
            'section' => $section,
            'errors' => Session::flashed('errors', []),
        ], 'layouts/teacher');
    }

    private function oldInput(array $input): array
    {
        $oldInput = [];
        foreach ($input as $field => $value) {
            $oldInput[$field] = is_array($value)
                ? array_values(array_filter($value, 'is_string'))
                : (is_string($value) ? trim($value) : '');
        }

        return $oldInput;
    }

    private function routeId(Request $request): ?int
    {
        $value = filter_var($request->route('section'), FILTER_VALIDATE_INT);
        return $value !== false && $value > 0 ? $value : null;
    }

    private function notFound(string $title): Response
    {
        return Response::html(View::render('errors/404', ['pageTitle' => $title], 'layouts/main'), 404);
    }
}
