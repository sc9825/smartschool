function validateForm() {

    let inputs = document.querySelectorAll(
        "input[required], select[required]"
    );

    for (let i = 0; i < inputs.length; i++) {

        if (inputs[i].value.trim() === "") {

            alert("Please fill all required fields.");

            inputs[i].focus();

            return false;
        }
    }

    return true;
}