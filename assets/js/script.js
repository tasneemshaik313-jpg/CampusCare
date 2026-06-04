// CampusCare Script File

// Delete Confirmation

function confirmDelete()
{
    return confirm("Are you sure you want to delete this record?");
}

// Logout Confirmation

function confirmLogout()
{
    return confirm("Are you sure you want to logout?");
}

// Form Validation

function validateComplaint()
{
    let title = document.forms["complaintForm"]["title"].value;
    let description = document.forms["complaintForm"]["description"].value;

    if(title == "")
    {
        alert("Please enter complaint title");
        return false;
    }

    if(description == "")
    {
        alert("Please enter complaint description");
        return false;
    }

    return true;
}

// Search Validation

function validateSearch()
{
    let search = document.getElementById("search").value;

    if(search.trim() == "")
    {
        alert("Please enter search keyword");
        return false;
    }

    return true;
}

// Auto Hide Alerts

setTimeout(function()
{
    let alertBox = document.querySelector(".alert");

    if(alertBox)
    {
        alertBox.style.display = "none";
    }

}, 3000);