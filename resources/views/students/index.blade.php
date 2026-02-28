<h2 style="text-align:center; font-family:Arial;">Students List</h2>

<div
    style="width:80%; margin:auto; background:#f9f9f9; padding:20px; border-radius:8px; box-shadow:0 0 10px rgba(0,0,0,0.1);">

    <a href="{{ route('students.create') }}"
        style="display:inline-block; margin-bottom:15px; padding:8px 15px; background:#28a745; color:white; text-decoration:none; border-radius:4px;">
        + Add Student
    </a>
    @if ($students->count() > 0)
        <table style="width:100%; border-collapse:collapse; font-family:Arial;">
            <tr style="background:#007bff; color:white;">
                <th style="padding:10px; border:1px solid #ddd;">Name</th>
                <th style="padding:10px; border:1px solid #ddd;">Email</th>
                <th style="padding:10px; border:1px solid #ddd;">Age</th>
                <th style="padding:10px; border:1px solid #ddd;">Action</th>
            </tr>

            @foreach ($students as $student)
                <tr>
                    <td style="padding:10px; border:1px solid #ddd; text-align:center;">{{ $student->name }}</td>
                    <td style="padding:10px; border:1px solid #ddd; text-align:center;">{{ $student->email }}</td>
                    <td style="padding:10px; border:1px solid #ddd; text-align:center;">{{ $student->age }}</td>
                    <td style="padding:10px; border:1px solid #ddd; text-align:center;">

                        <a href="{{ route('students.edit', $student->id) }}"
                            style="background:#ffc107; padding:5px 10px; text-decoration:none; color:black; border-radius:4px;">
                            Edit
                        </a>

                        <form action="{{ route('students.destroy', $student->id) }}" method="POST"
                            style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                style="background:#dc3545; color:white; padding:5px 10px; border:none; border-radius:4px; cursor:pointer;">
                                Delete
                            </button>
                        </form>

                    </td>
                </tr>
            @endforeach
        </table>
    @else
        <p>No Datas in Your DB!</p>
    @endif


</div>
