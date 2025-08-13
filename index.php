<?php
$first_name = $middle_name = $last_name = $gender = $preffix = $seven_digit = $email = "";
$first_name_Err = $middle_name_Err = $last_name_Err = $gender_Err = $preffix_Err = $seven_digit_Err = $email_Err = "";


if(isset($_POST['btnRegister'])) {

    if(empty($_POST["first_name"])) {
        $first_name_Err = "Required";
    } else {
        $first_name = $_POST["first_name"];
    }
    if(empty($_POST["middle_name"])) {
        $middle_name_Err = "Required";
    } else {
        $middle_name = $_POST["middle_name"];
    }
    if(empty($_POST["last_name"])) {
        $last_name_Err = "Required";
    } else {
        $last_name = $_POST["last_name"];
    }
    if(empty($_POST["gender"])){
        $gender_Err = "Required";
    } else {
        $gender = $_POST["gender"];
    }
if(empty($_POST["preffix"])) {
        $preffix_Err = "Required";
    } else {
        $preffix = $_POST["preffix"];
    }
    if(empty($_POST["seven_digit"])) {
        $seven_digit_Err = "Required";
    } else {
        $seven_digit = $_POST["seven_digit"];
    }
    if(empty($_POST["email"])) {
        $email_Err = "Required";
    } else {
        $email = $_POST["email"];
    }

   if($first_name && $middle_name && $last_name && $gender && $preffix && $seven_digit && $email) {
      
        if (!preg_match("/^[a-zA-Z ]*$/", $first_name)) {
            $first_name_Err = "Letra lang at space ang kailangn wag kang jejemon!";
        }else{
            $count_first_name = strlen($first_name);
            if($count_first_name < 2 ) {
                $first_name_Err = "Masyadong maiksi ang name mo kapatid!";
            }else{
                if (!preg_match("/^[a-zA-Z ]*$/", $middle_name)) {
                    $middle_name_Err = "Letra lang at space ang kailangn wag kang jejemon!";
                }else{
                    $count_middle_name = strlen($middle_name);
                    if($count_middle_name < 2 ) {
                        $middle_name_Err = "Masyadong maiksi ang name mo kapatid!";
                    }else{
                        if (!preg_match("/^[a-zA-Z ]*$/", $last_name)) {
                            $last_name_Err = "Letra lang at space ang kailangn wag kang jejemon!";
                        }else{
                            $count_last_name = strlen($last_name);
                            if($count_last_name < 2 ) {
                                $last_name_Err = "Masyadong maiksi ang name mo kapatid!";
                            }else{
                                if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                                    $email_Err = "Invalid email format";
                            
                        
                        }else{
                            $count_seven_digit = strlen($seven_digit);
                            if($count_seven_digit < 7 ) {
                                $seven_digit_Err = "Masyadong maiksi ang seven digit mo kapatid!";
                        }else{
                            function random_password ($length = 5) {
                                $str = "0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ";
                                $shuffled = substr ( str_shuffle ($str), 0, $length );
                                return $shuffled;
                            }
                            $password = random_password(8);

                            include("connections.php");
                            mysqli_query($connections, "INSERT INTO tbl_user (first_name, middle_name, last_name, gender, preffix, seven_digit, email, password) VALUES ('$first_name', '$middle_name', '$last_name', '$gender', '$preffix', '$seven_digit', '$email', '$password')");
                            echo "<script>window.location.href='success.php'</script>";
                        }
                        
                        }
                    }
                }
   }
        }
    }
    }
    }
}

?>
<style>
    .error{color:red;
    }
    
</style>


<script type="application/javascript">
    function isNumberKey(evt){
        var charCode = (evt.which) ? evt.which : evt.keyCode;
        if (charCode > 31 && (charCode < 48 || charCode > 57)) {
            return false;
        }
        return true;
    }
</script>

<form method ="POST">

<center>
    <table border="0" width="50%">
<tr><td> <input type = "text" name = "first_name" placeholder="First name" value= "<?php echo $first_name;?>"> <span class="error"><?php echo $first_name_Err;?></span></td><tr></tr>
<tr><td> <input type = "text" name = "middle_name" placeholder="Middle name" value= "<?php echo $middle_name;?>"> <span class="error"><?php echo $middle_name_Err;?></span></td><tr></tr>
<tr><td> <input type = "text" name = "last_name" placeholder="Last name" value= "<?php echo $last_name;?>"><span class="error"><?php echo $last_name_Err?></span></td><tr></tr>

<tr>
<td>
    <select name="gender">
        <option value="" disabled <?php echo $gender === "" ? "selected" : ""; ?>> Select Gender</option>
        <option value="Male" <?php if ($gender === "Male") { echo "selected"; } ?>>Male</option>
        <option value="Female" <?php if ($gender === "Female") { echo "selected"; } ?>>Female</option>
</select> <span class="error"><?php echo $gender_Err;?></span>
</td>
</tr>

<tr>
    <td>
        <select name="preffix">
            <option name="preffix" id="preffix" value="">Network Provided (Globe,Smart, Sun,TNT,TM,etc.)</option>
           
            <option name="preffix" id="preffix" value="0813"  <?php if ($preffix=="0813") { echo "selected";}?>>0813</option>
            <option name="preffix" id="preffix" value="0817"<?php if ($preffix=="0817") { echo "selected";}?>>0817</option>
            <option name="preffix" id="preffix" value="0905"<?php if ($preffix=="0905") { echo "selected";}?>>0905</option>
            <option name="preffix" id="preffix" value="0906"<?php if ($preffix=="0906") { echo "selected";}?>>0906</option>
            <option name="preffix" id="preffix" value="0907"<?php if ($preffix=="0907") { echo "selected";}?>>0907</option>
        </select> <span class="error"><?php echo $preffix_Err;?></span>
    <input type="text" name="seven_digit" value="<?php echo $seven_digit;?>" maxlength="7" placeholder="Other Seven digit" onkeypress='return isNumberKey(event)'> <span class="error"><?php echo $seven_digit_Err;?></span>
    </td>
    </td>
</tr>

<tr>
    <td>
        <input type="text" name="email" value="<?php echo $email;?>" placeholder="Email"><span class="error"><?php echo $email_Err;?></span>
    </td>
</tr>
<tr>
    <td>
        <hr>
</td>
</tr>

<tr>
    <td>
        <input type="submit" name="btnRegister" value="Register">
    </td>
</tr>
    </table>
</center>
</form>