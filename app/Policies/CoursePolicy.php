<?php
// app/Policies/CoursePolicy.php
namespace App\Policies;

use App\Models\User;
use App\Models\Course;

class CoursePolicy
{
    public function create(User $user)
    {
        return $user->isTeacher() || $user->isAdmin();
    }

    public function update(User $user, Course $course)
    {
        return $user->isTeacher() && $user->id == $course->teacher_id;
    }

    public function view(User $user)
    {
        return $user->isStudent() || $user->isTeacher() || $user->isAdmin();
    }
}
