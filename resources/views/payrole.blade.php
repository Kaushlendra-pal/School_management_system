<script>

const API_URL = "http://127.0.0.1:8000/api/payrolls";

function submitPayroll() {

    let data = {
        employee_name: document.getElementById("emp_name").value,
        salary: document.getElementById("salary").value,
        bonus: document.getElementById("bonus").value,
        deduction: document.getElementById("deduction").value
    };

    fetch(API_URL, {
        method: "POST",
        headers: {
            "Content-Type": "application/json",
            "Accept": "application/json"
        },
        body: JSON.stringify(data)
    })
    .then(response => response.json())
    .then(result => {

        console.log(result); // check response

        alert(result.message); // "Payroll saved successfully"

        // clear form
        document.getElementById("emp_name").value = "";
        document.getElementById("salary").value = "";
        document.getElementById("bonus").value = "";
        document.getElementById("deduction").value = "";

        // optional: reload table
        loadPayroll();
    })
    .catch(error => {
        console.error(error);
        alert("Error saving payroll!");
    });
}

</script>



