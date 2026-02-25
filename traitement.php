<?php 
    include'connexion.php';
    if(isset($_POST['btn'])){
        $point_depart=$_POST['point_depart'];
        $point_arrive=$_POST['point_arrive'];
        $date_heure=$_POST['date_heure'];
        $statut=$_POST['statut'];
        $photo=$_FILES['image_vehicule']['name'];
        $extension=explode(".",$photo);
        $vraiExtension= strtolower (end($extension));
        $tablrExt=['jpg','jpeg','png'];
        if( in_array($vraiExtension, $tablrExt)){
            $nomfichier=date("y-m-d").date("h-m-s");
            $vrainomFichier=$nomfichier.".".$vraiExtension;
            $chemin="image/".$vrainomFichier;
            $fichierTemp=$_FILES['image_vehicule']['tmp_name'];
            move_uploaded_file($fichierTemp, $chemin);
           //move-upload-file =($fichierTemp, $chemin);
           $req="INSERT INTO `courses`(`point_depart`, `point_arrive`, `date_heure`, `statut`, `image_vehicule`) VALUES ('$point_depart','$point_arrive','$date_heure', '$statut', '$chemin')";
           $execute=mysqli_query($connexion,$req);
           echo mysqli_error($connexion);
            echo $chemin;
           if($execute){
                echo"Course enregistrer avec succès ";
           }else
           {
            echo"Erreux lors de l'insertion";
           }
        }

        
    }
?>