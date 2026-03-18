<h2>Add Student</h2>

<form method="POST" action="/students/store">
    @csrf
    Name: <input type="text" name="name"><br><br>
    Email: <input type="text" name="email"><br><br>
    <button type="submit">Save</button>
</form>