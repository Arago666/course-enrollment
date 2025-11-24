const API_BASE = import.meta.env.VITE_API_URL || 'http://localhost:8000/api';

export interface Course {
    id: number;
    title: string;
    has_access: boolean;
    expires_at: string | null;
}

interface EnrollPayload {
    student_id: number | string;
    course_id: number;
    days: number;
}
export async function getStudentCourses(studentId: number | string): Promise<Course[]>
{
    const res = await fetch(`${API_BASE}/students/${studentId}/courses`);

    if (!res.ok) {
        throw new Error('Ошибка при загрузке курсов.');
    }

    return res.json();
}

export async function enroll(studentId: number | string, courseId: number, days: number): Promise<void> {
    const payload: EnrollPayload = {
        student_id: studentId,
        course_id: courseId,
        days
    };

    const res = await fetch(`${API_BASE}/enroll`, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(payload)
    });

    if (!res.ok) {
        let message = 'Ошибка при добавлении курса!';

        try {
            const body = await res.json();
            message = body.error || body.message || message;
        } catch {}

        throw new Error(message);
    }
}
