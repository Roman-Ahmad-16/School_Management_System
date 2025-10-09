<h1>Student Name</h1>
<h3>{{ $student->name ?? '' }}</h3>

<h1>Teacher Name :</h1>
<h4>{{ $student -> class -> teacher ->name }}</h4>

<h1>Class Name</h1>
<h3>{{ $student->class->name ?? ''}}</h3>

<h1>Subject Name</h1>
<h3>{{ $student->class->exams->title ?? ''}}</h3>
