<h2 style="text-align:center; font-family:Arial;">Add Student</h2>

<div style="width:40%; margin:auto; background:#f9f9f9; padding:20px; border-radius:8px; box-shadow:0 0 10px rgba(0,0,0,0.1); font-family:Arial;">

    <form action="{{ route('students.store') }}" method="POST">
        @csrf

        <label>Name:</label><br>
        <input type="text" name="name"
               style="width:100%; padding:8px; margin-bottom:10px; border:1px solid #ccc; border-radius:4px;"><br>

        <label>Email:</label><br>
        <input type="text" name="email"
               style="width:100%; padding:8px; margin-bottom:10px; border:1px solid #ccc; border-radius:4px;"><br>

        <label>Age:</label><br>
        <input type="number" name="age"
               style="width:100%; padding:8px; margin-bottom:15px; border:1px solid #ccc; border-radius:4px;"><br>

        <button type="submit"
                style="width:100%; padding:10px; background:#28a745; color:white; border:none; border-radius:4px; cursor:pointer;">
            Save
        </button>

    </form>

</div>
