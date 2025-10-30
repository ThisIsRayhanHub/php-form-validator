<?php

  if(isset($_POST["register"])){

      $UserName = $_POST["username"];
      $Email = $_POST["email"];
      $Password = $_POST["password"];
      $ConformPassword = $_POST["conformPass"];
    

    //   Name 
      if(empty($UserName)){
        $errName = "Name is required";
      }elseif(!preg_match('/^[A-Za-z- _. ]*$/',$UserName)){
        $errName = "Invalid Name!";
      }else{
        $crName = "Your Name is: $UserName ";
      }

    //   email 
    if(empty($Email)){
        $errEmail = "Email is required" ;
    }elseif(!filter_var($Email, FILTER_VALIDATE_EMAIL)){
        $errEmail = "Invalid Email !";
    }else{
        $crEmail = "Your Email is: $Email";
    }

    // password
    if(empty($Password)){
        $errPasword = "Password is required";
    }elseif(!preg_match('/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[^a-zA-Z0-9]).{6,}$/',$Password)){
         $errPasword = "Password must include at least 6 characters, with uppercase, lowercase, number, and special character.";
    }else{
        $crPassword="Your Password: $Password";
    }

    // conformPssword
    if(empty($ConformPassword)){
        $errConformPass ="ConformPassword is required";
    }elseif($Password !==$ConformPassword){
    $errConformPass = "Passwords do not match!";

    }else{
        $crConPass = "Your ConformPassword:";
    }


    if(isset($crName) && isset($crEmail)&& isset($crPassword)&& isset($crConPass)){
        $UserName = $Email = $Password = $ConformPassword  = null;
  
        $successMsg ="
        $crName,
        <br>
        $crEmail,
        <br>

        $crPassword,
        <br>

        $crConPass
        ";
       $crName = $crEmail = $crPassword = $crConPass = null;
    }
  }

?>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Validator in php</title>
    <!-- tailwindcss link -->
      <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex gap-5 justify-center items-center h-[100vh]">
      <div class="bg-white w-[100%] max-w-[350px] px-8 py-2 rounded-md shadow shadow-gray-100 ">
        <form action="" method="post">
            <h2 class="text-gray-800 font-bold text-2xl text-center mb-3">Register</h2>

            <!-- username -->
            <div class="">
                <label for="username" class="block text-gray-800 font-bold mb-1"> Enter Name </label>
                <input type="text" placeholder="Enter Name" id="username" name="username" value="<?= $UserName ?? null ?>" class="w-[100%] py-1 px-2 border-2 border-gray-300 rounded-md text-[14px] text-gray-700 mb-1 focus:outline-none focus:border-sky-500 <?= $errName ? 'border-red-500 focus:border-red-500': "" ?> <?= $crName ? 'border-green-500 focus:border-green-500':''?> >">
                <small class=" block text-red-500 text-[12px]"> <?= $errName ?? null ?> </small>
            </div>

            <!-- email -->
            <div class="">
                <label for="email" class="block text-gray-800 font-bold mb-1">Email</label>
                <input type="text" placeholder="Enter Email" id="email" name="email" value="<?= $Email ??null?>" class="w-[100%] py-1 px-2  border-2 border-gray-300 rounded-md text-[15px] text-gray-700 mb-1 focus:outline-none focus:border-sky-500 <?= $errEmail ? 'border-red-500 focus:border-red-500' : '' ?>  <?=$crEmail ? 'border-green-500 focus:border-green-500':'' ?>">
                <small class=" text-red-500 text-[12px]"><?= $errEmail ??null?></small>
            </div>

            <!-- password -->
            <div class="">
                <label for="password"  class="block text-gray-800 font-bold mb-1">Password</label>
                <input type="password" placeholder="Enter password" id="password" name= "password" value="<?= $Password ?? null?>" class="w-[100%] py-1 px-2  border-2 border-gray-300 rounded-md text-[15px] mb-1 text-gray-700 focus:outline-none focus:border-sky-500 <?= $errPasword ? 'border-red-500 focus:border-red-500' : '' ?>  
                <?=$crPassword ? 'border-green-500 focus:border-green-500':'' ?>">
                <small class=" text-red-500 text-[12px]"><?= $errPasword ??null ?></small>
            </div>

            <!-- conformPssword -->
            <div class="">
                <label for="conformPssword" class="block text-gray-800 font-bold mb-1">ConformPssword</label>
                <input type="password" placeholder="Enter ConformPssword" id="conformPssword" value="<?= $ConformPassword ?? null?>"  name ="conformPass" class="w-[100%] py-1 px-2 border-2 border-gray-300 rounded-md text-[15px] mb-1 text-gray-700 focus:outline-none focus:border-sky-500 <?= $errConformPass ? 'border-red-500 focus:border-red-500' : '' ?>  <?=$crConPass ? 'border-green-500 focus:border-green-500':'' ?>">
                <small class=" text-red-500 text-[12px] "><?= $errConformPass ?? null ?></small>
            </div>
         
            <button type="submit" name="register" class="bg-blue-500 py-1 px-2 mt-4  text-white font-semibold rounded-md cursor-pointer hover:bg-blue-700">Register</button>
        </form>
      </div>
      
        <!-- successMsg -->
      <div class=" block w-max bg-white p-5 rounded ml-5 text-green-600" >
         <?= $successMsg ?? null?>
       </div>
</body>
</html>

