
// 
// INVOICE CALCULATIONS
// 

const invoiceTable = document.getElementById("invoice-items-table");

if (invoiceTable) {

    const addItemButton = document.getElementById("add-item-button");

    // Add another invoice item
    addItemButton.addEventListener("click", function() {

        const tbody = invoiceTable.querySelector("tbody");

        const newRow = document.createElement("tr");

        newRow.innerHTML = `
            <td>
                <input type="text" name="description[]"
                       placeholder="Service description" required>
            </td>

            <td>
                <input type="number" name="quantity[]"
                       value="1" min="0.01" step="0.01" required>
            </td>

            <td>
                <input type="number" name="unit_price[]"
                       value="0.00" min="0" step="0.01" required>
            </td>

            <td>
                R <span class="line-total">0.00</span>
            </td>

            <td>
                <button type="button" class="remove-item-button">
                    Remove
                </button>
            </td>
        `;

        tbody.appendChild(newRow);

        calculateInvoiceTotals();

    });

    // Remove an invoice item
    invoiceTable.addEventListener("click", function(event) {

        if (event.target.classList.contains("remove-item-button")) {

            const rows = invoiceTable.querySelectorAll("tbody tr");

            // Keep at least one invoice item
            if (rows.length > 1) {

                event.target.closest("tr").remove();

                calculateInvoiceTotals();

            } else {

                alert("An invoice must have at least one item.");

            }

        }

    });


    const taxInput = document.getElementById("tax_amount");

    // Calculate invoice totals
    function calculateInvoiceTotals() {

        let subtotal = 0;

        const rows = invoiceTable.querySelectorAll("tbody tr");

        rows.forEach(function(row) {

            const quantity = parseFloat(
                row.querySelector('[name="quantity[]"]').value
            ) || 0;

            const unitPrice = parseFloat(
                row.querySelector('[name="unit_price[]"]').value
            ) || 0;

            const lineTotal = quantity * unitPrice;

            row.querySelector(".line-total").textContent =
                lineTotal.toFixed(2);

            subtotal += lineTotal;

        });

        const tax = parseFloat(taxInput.value) || 0;

        const total = subtotal + tax;

        document.getElementById("subtotal").value =
            subtotal.toFixed(2);

        document.getElementById("total_amount").value =
            total.toFixed(2);

    }

    // Recalculate when quantities or prices change
    invoiceTable.addEventListener("input", function(event) {

        if (
            event.target.matches('[name="quantity[]"]') ||
            event.target.matches('[name="unit_price[]"]')
        ) {
            calculateInvoiceTotals();
        }

    });

    // Recalculate when tax changes
    taxInput.addEventListener("input", calculateInvoiceTotals);

}
