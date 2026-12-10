<?php

include("utils/init.php");
require_role("admin");
header("Content-Type: application/json");

if ($_SERVER["REQUEST_METHOD"]!== "DELETE") {
  http_response_code(405);
  exit();
};

$_BODY = get_json_request_body();

if (isset($_BODY["transactionId"])) {
  $inputs["id"] = (int)$_BODY["transactionId"];
} else {
  http_response_code(400);
  write_json_response_body([
    "success" => FALSE,
    "error" => "transactionId key is missing from payload"
  ]);
}

// if (isset($_GET["creditcard"])) {
//   $inputs["creditcard_id"] = (int)$_GET["creditcard"];
// }

if (isset($inputs["id"])) {
  $statement = $database->prepare(
    "DELETE FROM `transactions` WHERE `id` = ?"
  );
  $statement->execute([$inputs["id"]]);
  $deletedRowCount = $statement->rowCount();

  if ($deletedRowCount === 1) {
    http_response_code(200);
    write_json_response_body([
      "success" => TRUE
    ]);
  } else {
    http_response_code(404);
    write_json_response_body([
      "success" => FALSE,
      "error" => "transaction not found"
    ]);
  }
}

// if (isset($inputs["creditcard_id"])) {
//   redirect("index.php?creditcard=" . $inputs["creditcard_id"]);
// }

// redirect("index.php");