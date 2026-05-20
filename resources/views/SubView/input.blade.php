<div>
    <h1>Input Form</h1>
    <form action="/submit" method="POST"></form>

        <label for="name">Name:</label>
        <input type="text" id="name" name="name" required value="{{ $name ?? '' }}"><br><br>
        <label for="email">Email:</label>
        <input type="email" id="email" name="email" required value="{{ $email ?? '' }}"><br><br>
        <input type="submit" value="Submit">
</div>
