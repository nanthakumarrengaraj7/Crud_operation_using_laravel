<h2 style="text-align:center; font-family:Arial;">Edit Student</h2>

<div style="width:40%; margin:auto; background:#f9f9f9; padding:20px; border-radius:8px; box-shadow:0 0 10px rgba(0,0,0,0.1); font-family:Arial;">

    <form action="{{ route('students.update', $student->id) }}" method="POST">
        @csrf
        @method('PUT')

        <label>Name:</label><br>
        <input type="text" name="name" value="{{ $student->name }}"
               style="width:100%; padding:8px; margin-bottom:10px; border:1px solid #ccc; border-radius:4px;"><br>

        <label>Email:</label><br>
        <input type="text" name="email" value="{{ $student->email }}"
               style="width:100%; padding:8px; margin-bottom:10px; border:1px solid #ccc; border-radius:4px;"><br>

        <label>Age:</label><br>
        <input type="number" name="age" value="{{ $student->age }}"
               style="width:100%; padding:8px; margin-bottom:15px; border:1px solid #ccc; border-radius:4px;"><br>

        <button type="submit"
                style="width:100%; padding:10px; background:#007bff; color:white; border:none; border-radius:4px; cursor:pointer;">
            Update
        </button>

    </form>

</div>
