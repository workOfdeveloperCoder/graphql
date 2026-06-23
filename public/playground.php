<!DOCTYPE html>
<html>
<head>
    <title>GraphQL Playground</title>
    <style>
        body { font-family: Arial; margin: 20px; }
        textarea { width: 100%; height: 150px; }
        pre { background: #111; color: #0f0; padding: 10px; }
        button { padding: 10px 20px; margin-top: 10px; }
    </style>
</head>
<body>

<h2>GraphQL Playground</h2>

<textarea id="query">
query {
  users {
    id
    name
    email
  }
}
</textarea>

<br>
<button onclick="runQuery()">Run Query</button>

<pre id="result"></pre>

<script>
function runQuery() {

    fetch("index.php", {
        method: "POST",
        headers: {
            "Content-Type": "application/json"
        },
        body: JSON.stringify({
            query: document.getElementById("query").value
        })
    })
    .then(res => res.json())
    .then(data => {
        document.getElementById("result").textContent =
            JSON.stringify(data, null, 2);
    });
}
</script>

</body>
</html>