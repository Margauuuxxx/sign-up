<?php
include '../../../header.php';

echo("Form signup");


$errors = [];
$success = [];
if(isset($_POST['btn'])){


    if(notEmpty(['name', 'email', 'password', 'confirm_password'])){
        
        
        extract($_POST);

        // vérification des variables

        $name = htmlspecialchars($name);
        $email = htmlspecialchars($email);
        $password = htmlspecialchars($password);
        $confirm_password = htmlspecialchars($confirm_password);


        // verification si la varibale name fait au moin 4 caractères
        if(verifLenght($name, 4)){

            $errors[] = 'Nom trop court minimum 4 caractères';
        }


            // verification si la varibale mot de passe fait au moin 4 caractères
        if(verifLenght($password, 4)){

            $errors[] = 'Mot de passe trop court minimum 4 caractères';
        }

            // verification de l'email
        if(verifEmail($email)){

            $errors[] = 'Adresse email incorrect';
        }

        // verification si les mots de passe sont identiques
        if($password != $confirm_password){

            $errors[]  = 'Les mots de passe ne sont pas identiques';
        }


        // hash du mdp
        $password = hash_mdp($password);
        

        // s'il n'y a pas d'erreur ajout dans la bd
        if(count($errors) == 0){


            // ajout dans la bd

            $req = $db->prepare('INSERT INTO user(nom, email, mdp) VALUE(:nom, :email, :mdp)' );

            $req->execute(([

                    ':nom'=>$name,
                    ':email'=>$email,
                    ':mdp'=>$password,

            ]));

            $success[] = 'Inscription réussie';
        }
        


    }else{

        $errors[] = 'Veillez remplir tous les champs';
    }


}