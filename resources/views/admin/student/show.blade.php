<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">

<div class="container mt-5">
    <div class="card shadow-lg border-0 rounded-4 p-4">
        <div class="card-body">
            <h2 class="text-center mb-4 text-primary fw-bold">🎓 Student Report</h2>
            
            {{-- Student Basic Info --}}
            <div class="row mb-4">
                <div class="col-md-6">
                    <h5 class="fw-bold text-secondary">Student Name:</h5>
                    <p class="fs-5">{{ $student->name ?? 'N/A' }}</p>
                </div>
                <div class="col-md-6">
                    <h5 class="fw-bold text-secondary">Class Name:</h5>
                    <p class="fs-5">{{ $student->class->name ?? 'N/A' }}</p>
                </div>
            </div>

            {{-- Teacher Info --}}
            <div class="mb-4">
                <h5 class="fw-bold text-secondary">Teacher Name:</h5>
                <p class="fs-5">{{ $student->class->teacher->name ?? 'N/A' }}</p>
            </div>

            {{-- Exams & Subjects --}}
            <div class="mb-4">
                <h4 class="fw-bold text-primary border-bottom pb-2">📘 Exams & Subjects</h4>
                <table class="table table-bordered align-middle mt-3 shadow-sm">
                    <thead class="table-primary">
                        <tr>
                            <th>Exam Title</th>
                            <th>Subject</th>
                            <th>Marks Obtained</th>
                        </tr>
                    </thead>
                    <tbody>
@foreach ($student->class->exams as $exam)
    @php
        $mark = $student->mark()->where('exam_id', $exam->id)->first();
    @endphp
    <tr>
        <td>{{ $exam->title ?? 'N/A' }}</td>
        <td>{{ $exam->subject->name ?? 'N/A' }}</td>
        <td>{{ $mark->marks_obtained ?? 'Not Marked Yet' }}</td>
    </tr>
@endforeach

                    </tbody>
                </table>
            </div>

            {{-- Back Button --}}
            <div class="text-center mt-4">
                <a href="{{ route('student.index') }}" class="btn btn-outline-primary px-4 py-2 rounded-pill">
                    ⬅️ Back to Students
                </a>
            </div>
        </div>
    </div>
</div>
