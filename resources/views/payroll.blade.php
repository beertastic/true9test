<html>
<body>
<header>
    <h1>True9 Test</h1>
</header>
<main>
    <p>Provide a year and month</p>

    <form action="/api/v1/payday_lookup" method="post">

        Year: <input type="year" name="year"  min="2020" max="2030" value="">
        <br />
        Month: <input type="number" name="month" min="1" max="12" value="">
        <br />
        <input type="submit">

    </form>

    <hr />

    If the form resets, there was an error with your input data. Please ensure that your month is between 1 and 12 and your year is from 2020 to 2030
<p />In an ideal world, we'd add some lovely ajax calls to fetch the results and pretty them up a little bit.. but pixels are not important; data is. :)
</main>
</body></html>
