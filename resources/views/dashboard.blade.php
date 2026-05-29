@include('header');



<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<script>

function logout()
{
    let token = localStorage.getItem("token");

    $.ajax({

        url : "http://127.0.0.1:8000/api/logout",

        type : "POST",

        headers : {

            Authorization : 'Bearer ' + token

        },

        success : function(response)
        {

            alert(response.message);

            localStorage.removeItem("token");
            localStorage.removeItem("user");

            window.location.href = "/";

        }

    });

}
</script>

{{-- Income js code --}}
<script>

function selectStudent(element, name, id, balance)
{
    document.getElementById("collStudentSearch").value = name;
}

function submitCollection()
{

    let student_name = document.getElementById("collStudentSearch").value;

    let amount = document.getElementById("collAmount").value;

    let payment_date = document.getElementById("collDate").value;

    let payment_method = document.getElementById("collMethod").value;

    let mpesa_ref = document.getElementById("collMpesaRef").value;

    let notes = document.querySelector("textarea").value;


    // VALIDATION

    if(student_name == "")
    {
        alert("Please select student");
        return;
    }

    if(amount == "")
    {
        alert("Please enter amount");
        return;
    }

    if(payment_date == "")
    {
        alert("Please select payment date");
        return;
    }

    if(payment_method == "")
    {
        alert("Please select payment method");
        return;
    }


    // API CALL

    fetch("http://127.0.0.1:8000/api/add-income", {

        method: "POST",

        headers: {

            "Content-Type": "application/json",
            "Accept": "application/json"

        },

        body: JSON.stringify({

            student_name: student_name,
            amount: amount,
            payment_date: payment_date,
            payment_method: payment_method,
            mpesa_ref: mpesa_ref,
            notes: notes

        })

    })

    .then(response => response.json())

    .then(data => {

        console.log(data);

        if(data.status == true)
        {
            alert("Income Added Successfully");

            location.reload();
        }
        else
        {
            alert("Failed");
        }

    })

    .catch(error => {

        console.log(error);

        alert("API Error");

    });

}

</script>

{{-- Expense js code --}}

<script>

function submitExpense()
{

    let payee_name = document.getElementById("payee_name").value;

    let expense_date = document.getElementById("expense_date").value;

    let payee_phone = document.getElementById("payee_phone").value;

    let payee_email = document.getElementById("payee_email").value;

    let description = document.getElementById("description").value;

    let category = document.getElementById("category").value;

    let votehead = document.getElementById("votehead").value;

    let total_amount = document.getElementById("total_amount").value;

    let payment_mode = document.getElementById("payment_mode").value;

    let amount_words = document.getElementById("amount_words").value;


    fetch("http://127.0.0.1:8000/api/add-expense", {

        method: "POST",

        headers: {

            "Content-Type": "application/json",
            "Accept": "application/json"

        },

        body: JSON.stringify({

            payee_name: payee_name,
            expense_date: expense_date,
            payee_phone: payee_phone,
            payee_email: payee_email,
            description: description,
            category: category,
            votehead: votehead,
            total_amount: total_amount,
            payment_mode: payment_mode,
            amount_words: amount_words

        })

    })

    .then(response => response.json())

    .then(data => {

        console.log(data);

        alert(data.message);

        location.reload();

    })

    .catch(error => {

        console.log(error);

        alert("Error");

    });

}

</script>