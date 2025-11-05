<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>PHP Type Casting Tool</title>
  <style>
    body {
      background-color: #121212;
      color: #f5f5f5;
      font-family: Consolas, monospace;
      margin: 0;
      padding: 20px;
    }
    h1 {
      color: #00bcd4;
      text-align: center;
    }
    form {
      background: #1e1e1e;
      padding: 20px;
      border-radius: 12px;
      max-width: 500px;
      margin: 20px auto;
      box-shadow: 0 0 15px #000;
    }
    label {
      display: block;
      margin: 10px 0 5px;
    }
    input[type="text"], select {
      width: 100%;
      padding: 8px;
      border: none;
      border-radius: 6px;
      background: #2b2b2b;
      color: #fff;
    }
    button {
      margin-top: 15px;
      background-color: #00bcd4;
      color: #fff;
      border: none;
      padding: 10px 15px;
      border-radius: 6px;
      cursor: pointer;
      font-weight: bold;
    }
    button:hover {
      background-color: #0097a7;
    }
    .output {
      background: #1f1f1f;
      padding: 20px;
      border-radius: 12px;
      margin-top: 25px;
      white-space: pre-wrap;
      max-width: 600px;
      margin-left: auto;
      margin-right: auto;
      box-shadow: 0 0 10px #000;
    }
    .type {
      color: #00e676;
    }
    .arrow {
      color: #ff9800;
      font-weight: bold;
    }
  </style>
</head>
<body>

<h1>🔄 Smart PHP Type Casting Tool</h1>

<form method="POST">
  <label for="value">Enter a Value:</label>
  <input type="text" id="value" name="value" placeholder='e.g. "123", true, [1,2,3]' required>

  <label for="type">Select Data Type:</label>
  <select name="type" id="type" required>
    <option value="string">(string)</option>
    <option value="int">(int)</option>
    <option value="float">(float)</option>
    <option value="bool">(bool)</option>
    <option value="array">(array)</option>
    <option value="object">(object)</option>
    <option value="unset">(unset)</option>
  </select>

  <button type="submit">Cast Value</button>
</form>

<?php
function dump($value) {
    ob_start();
    var_dump($value);
    return htmlspecialchars(ob_get_clean());
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $value = $_POST['value'];
    $type = $_POST['type'];

    // Detect original type safely
    if (is_numeric($value)) {
        $evaluated = $value + 0;
    } elseif (strtolower($value) === "true") {
        $evaluated = true;
    } elseif (strtolower($value) === "false") {
        $evaluated = false;
    } elseif (strtolower($value) === "null") {
        $evaluated = null;
    } elseif (preg_match('/^\[.*\]$/', trim($value))) {
        $evaluated = json_decode(str_replace("'", '"', $value), true);
        if ($evaluated === null) $evaluated = $value;
    } else {
        $evaluated = $value;
    }

    // Save original type
    $originalType = gettype($evaluated);

    // Apply casting
    switch ($type) {
        case 'string': $casted = (string)$evaluated; break;
        case 'int': $casted = (int)$evaluated; break;
        case 'float': $casted = (float)$evaluated; break;
        case 'bool': $casted = (bool)$evaluated; break;
        case 'array': $casted = (array)$evaluated; break;
        case 'object': $casted = (object)$evaluated; break;
        // case 'unset': $casted = (unset)$evaluated; break;
        default: $casted = "Invalid type.";
    }

    $newType = gettype($casted);

    echo "<div class='output'>";
    echo "<h2>🧠 Casting Result</h2>";
    echo "<strong>Original Input:</strong> " . htmlspecialchars($value) . "<br>";
    echo "<strong>Type Change:</strong> <span class='type'>$originalType</span> <span class='arrow'>➡️</span> <span class='type'>$newType</span><br><br>";
    echo "<strong>After Casting ($type):</strong><br>";
    echo dump($casted);
    echo "</div>";
}
?>

</body>
</html>
