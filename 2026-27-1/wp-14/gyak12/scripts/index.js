const transactionTable = document.querySelector("table");

transactionTable.addEventListener("click", onDeleteClick);

async function onDeleteClick(event) {
  if (event.target.dataset.action !== "delete") {
    return;
  }

  const transactionId = event.target.dataset.id;

  const response = await fetch("delete-transaction.php", {
    method: "DELETE",
    body: JSON.stringify({ transactionId: transactionId })
  });

  const responseData = await response.json();
  console.log(responseData);

  if (response.ok) {
    const tableRow = event.target.closest("tr");
    tableRow.remove();
  }
}