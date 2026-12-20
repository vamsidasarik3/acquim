<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
<style>
    .switch {
        position: relative;
        display: inline-block;
        width: 60px;
        height: 34px;
    }
    .switch input {
        opacity: 0;
        width: 0;
        height: 0;
    }
    .slider {
        position: absolute;
        cursor: pointer;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background-color: #ccc;
        transition: .4s;
        border-radius: 34px;
    }
    .slider:before {
        position: absolute;
        content: "";
        height: 26px;
        width: 26px;
        left: 4px;
        bottom: 4px;
        background-color: white;
        transition: .4s;
        border-radius: 50%;
    }
    input:checked + .slider {
        background-color: #4CAF50;
    }
    input:checked + .slider:before {
        transform: translateX(26px);
    }
    .switch01 {
        position: relative;
        display: inline-block;
        width: 60px;
        height: 34px;
    }
    .switch01 input {
        opacity: 0;
        width: 0;
        height: 0;
    }
    .slider01 {
        position: absolute;
        cursor: pointer;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background-color: #ccc;
        transition: .4s;
        border-radius: 34px;
    }
    .slider01:before {
        position: absolute;
        content: "";
        height: 26px;
        width: 26px;
        left: 4px;
        bottom: 4px;
        background-color: white;
        transition: .4s;
        border-radius: 50%;
    }
    input:checked + .slider {
        background-color: #4CAF50;
    }
    input:checked + .slider:before {
        transform: translateX(26px);
    }
    .form-switch .form-check-input {
        width: 60px;
        height: 34px;
    }
    .form-check-input:checked{
        background-color:  #4CAF50;
    border-color:  #4CAF50;
    }
</style>
</head>
<body>
<?php
include('header.php');
?>

   <div class="container-fluid mt-2">
    <div class="card" style="border-radius: 10px;" >
        <div class="p-1  " style="float: right; text-align: right;width: 100%;">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-x-lg" viewBox="0 0 16 16">
                <path d="M2.146 2.854a.5.5 0 1 1 .708-.708L8 7.293l5.146-5.147a.5.5 0 0 1 .708.708L8.707 8l5.147 5.146a.5.5 0 0 1-.708.708L8 8.707l-5.146 5.147a.5.5 0 0 1-.708-.708L7.293 8z"/>
              </svg> 
        </div>
        <div class="card-body">
          <div class="row  " >
            <div class="col-md-4 col-xl-4 col-lg-4">
                <div style="display: flex; ">
             <div >
                <img src="dist/img/perosnoic.webp" alt="45" style="width: 100px;height: 100px;border: 3px solid #3a8dbb;
                border-radius: 50%;"/>
             </div>
             <div style="margin-left: 10px;">
                <div style="color: #3a8dbb;">Processing Person</div>
                <div> <label class="switch">
                    <input type="checkbox" id="toggleSwitch">
                    <span class="slider"></span>
                </label>
                <span id="status"> </span></div>
                <div>
                    Manoj test
                </div>
                <div style="color: rgb(194, 191, 191);">
                    5183-safg
                </div>
             </div>
             <div style="margin-left: 10px;">
                <svg xmlns="http://www.w3.org/2000/svg" color="rgb(194, 191, 191)" width="16" height="16" fill="currentColor" class="bi bi-person-circle" viewBox="0 0 16 16">
                    <path d="M11 6a3 3 0 1 1-6 0 3 3 0 0 1 6 0"/>
                    <path fill-rule="evenodd" d="M0 8a8 8 0 1 1 16 0A8 8 0 0 1 0 8m8-7a7 7 0 0 0-5.468 11.37C3.242 11.226 4.805 10 8 10s4.757 1.225 5.468 2.37A7 7 0 0 0 8 1"/>
                  </svg>
             </div>
            </div>
        </div>
            <div class="col-md-4 col-xl-4 col-lg-4">
                
            </div>
            <div class="col-md-4 col-xl-4 col-lg-4">
                <div style="display: flex;">
                    <div>
                        <button class="btn btn-info" style="background-color: #3a8dbb;color: white;outline: none;">Add New Visa</button>
                    </div>
                    <div style="margin-left: 20px;">
                        <button class="btn btn-info" style="background-color: #3a8dbb;color: white;outline: none;">Add New Visa</button>
                    </div>

                </div>
            </div>
          </div>
          <div class="container-fluid mt-3">
            <div class="row" style="background-color: rgb(230, 230, 230);padding: 1rem; border-radius: 10px;">
            <div class="col-md-4 col-xl-4 col-lg-4">
                  <div>
                    <span>
                        <svg xmlns="http://www.w3.org/2000/svg" style="color: red;" width="16" height="16" fill="currentColor" class="bi bi-x-lg" viewBox="0 0 16 16">
                            <path d="M2.146 2.854a.5.5 0 1 1 .708-.708L8 7.293l5.146-5.147a.5.5 0 0 1 .708.708L8.707 8l5.147 5.146a.5.5 0 0 1-.708.708L8 8.707l-5.146 5.147a.5.5 0 0 1-.708-.708L7.293 8z"/>
                          </svg>
                    </span>
                    <span style="color: #3a8dbb;">
Work Visa
                    </span>
                  </div>
            </div>
            <div class="col-md-4 col-xl-4 col-lg-4">
                <div>
                    <select class="form-select" style="width: 10rem;background-color: orange;" aria-label="Default select example">
                        <option selected>Preparing</option>
                        <option value="1">One</option>
                        <option value="2">Two</option>
                        <option value="3">Three</option>
                      </select>
                </div>
            </div>
            <div class="col-md-4 col-xl-4 col-lg-4">
                <div>
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" id="flexSwitchCheckDefault">
                        <label class="form-check-label mt-2" style="margin-left: 5px;" for="flexSwitchCheckDefault">Progress</label>
                      </div>
                </div>
            </div>
            </div>
          </div>
        </div>
      </div>
   </div> 
   <script>
    const toggleSwitch = document.getElementById("toggleSwitch");
    const statusText = document.getElementById("status");

    toggleSwitch.addEventListener("change", function() {
        if (this.checked) {
            statusText.textContent = "Active";
        } else {
            statusText.textContent = "Deactive";
        }
    });
</script>
 
</body>
</html>