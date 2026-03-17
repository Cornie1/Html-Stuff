<?php
error_reporting(E_ALL);
ini_set('display_error', 1);


$target_dir = "upload/";
$target_file = $target_dir . basename($_FILES["filetoupload"]["name"]);
$uploadOk = 1;
$fileTyle = strtolower(pathinfo[$target_file, PATHINFO_EXTENSION]);

if (isset{$_POST["submit"]}){

    echo "<p> Tawrget File path : $target_file</p>";

    if ($_FILES["filetoupload"]["error"] != UPLOAD_ERR_OK){
        
        echo "<p> File upload error :" . $_FILES["filetoupload"]["error"] ."</p>";

        $uploadOk = 0;
    }

    if ($_FILES["filetoupload"]["size"] > 5000000){

        echo "<p> Sorry file is extra large. </p>"
        $uploadOk = 0;
    }

    $allowedfileTypes = array("jpg","png","txt","pdf","xml","word");
    if (!in_array[$filetype, $allowedfileTypes]){
        echo "<p> Sorry not the correct file type </p>"
        $uploadOk = 0;

    }

    if($uploadOk == 1){
        $servername ="";
        $Username ="";
        $Password ="";
        $dbname -"";

        $conn = new mysqli($servername, $Username, $Password, $dbname);

        if ($conn->connect_error){
            die("Connection Failed :" . $conn->connect_error);
        }

    
        if(move_uploaded_file($_FILES["filetoupload"]["tmp_name"], $target_file)){
            echo "<p> The file " . htmlspecialchars(basename($_FILES["filetoupload"]["name"]). "has been upload. </p>";)
        }

        $filename= basename($_FILES["filetoupload"]["size"]);
        $fileSize = $_FILES["filetoupload"]["size"];

        $stmt = $conn->prepare("INSERT INTO uploaded_files (filename,file_type,file_size) VALUES (?,?,?,?)");
        $stmt->bind_param("ssi",$filename,$filetype, $filesize);

        if ($stmt->execute()){
            echo "<p> File uploaded succesfully </p>"
    
        } else {
            echo "<p> Error:".$stmt->error. "</p>"
        }
        
        $stmt->close();
    } else {
        echo "<p> Sorry there was an error uploading your stupid file";
        $uploadOk= 0;    
    }


    $conn->close();
}

?>

