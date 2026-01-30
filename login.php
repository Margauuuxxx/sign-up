<?php
include '../../../header.php';

echo("Form login");


include_once 'signup.php' ;


?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription</title>
    <style>
        /* Reset et styles de base */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        body {
            background-color: #f5f5f5;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            color: #333;
            padding: 20px;
            margin: 0;
        }
        
        body > *:not(.form-container) {
            display: none;
        }
        
        
        
        /* En-tête */
        .form-header {
            text-align: left;
            margin-bottom: 40px;
        }
        
        .form-header h1 {
            color: #000000;
            font-size: 50px;
            font-weight: 300;
            margin-bottom: 0;
            letter-spacing: 0.5px;
        }
        
        .form-header p {
            display: none;
        }
        
        /* Champs de formulaire */
        .form-group {
            margin-bottom: 25px;
            position: relative;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 400;
            color: #000000;
            font-size: 20px;
            letter-spacing: 0.3px;
        }
        
        .form-group input {
            width: 100%;
            padding: 14px 15px;
            border: 1px solid #e0e0e0;
            border-radius: 8px;
            font-size: 14px;
            transition: all 0.3s;
            background-color: #fff;
        }
        
        .form-group input:focus {
            border-color: #ddd;
            box-shadow: none;
            outline: none;
        }
        
        .form-group input::placeholder {
            color: transparent;
        }
        
        /* Style pour les deux derniers champs (email) */
        .form-group:nth-child(4) input,
        .form-group:nth-child(5) input {
            background-color: #f9f9f9;
        }
        
        .form-group i {
            display: none;
        }
        
        /* Petit texte sous les inputs */
        .form-hint {
            display: block;
            margin-top: 6px;
            font-size: 15px;
            color: #6d6d6d;
        }
        
        /* Bouton de soumission */
        .submit-btn {
            width: 50%;
            padding: 14px;
            background-color: #f5f5f5;
            border: 1px solid #1bff02;
            border-radius: 10px;
            color: #333;
            font-size: 15px;
            font-weight: 400;
            cursor: pointer;
            transition: all 0.3s;
            margin-top: 20px;
        }

        .submit2-btn {
            width: 70%;
            padding: 14px;
            background-color: #f5f5f5;
            border: 1px solid #0220ff;
            border-radius: 10px;
            color: #333;
            font-size: 15px;
            font-weight: 400;
            cursor: pointer;
            transition: all 0.3s;
            margin-top: 20px;
        }
        
        .submit-btn:hover {
            background-color: #ffffff;
        }
        
        /* Lien de connexion */
        .login-link {
            text-align: center;
            margin-top: 25px;
            font-size: 13px;
            color: #999;
            display: none;
        }
        
        .login-link a {
            color: #333;
            text-decoration: none;
            font-weight: 500;
        }
        
        .login-link a:hover {
            text-decoration: underline;
        }
        
        /* Responsive */
        @media (max-width: 480px) {
            .form-container {
                padding: 40px 30px;
            }
            
            .form-header h1 {
                font-size: 28px;
            }
        }
    </style>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <script src="https://www.google.com/recaptcha/api.js" async defer></script>
</head>
<body>
    <div class="form-container">
        <div class="form-header">
            <h1>Inscription</h1>
        </div>
        
        <form action="" method="POST">
            <div class="form-group">
                <label for="pseudo">Pseudo (non modifiable)</label>
                <input type="text" id="pseudo" name="pseudo" required>
            </div>
            
            <div class="form-group">
                <label for="prenom">Prénom</label>
                <input type="text" id="prenom" name="prenom" required>
                <span class="form-hint">(Au - 6 caractères)</span>
            </div>
            
            <div class="form-group">
                <label for="nom">Nom</label>
                <input type="text" id="nom" name="nom" required>
            </div>
            
            <div class="form-group">
                <label for="email">eMail</label>
                <input type="email" id="email" name="email" required>
            </div>
            
            <div class="form-group">
                <label for="confirm_email">Confirmez eMail</label>
                <input type="email" id="confirm_email" name="confirm_email" required>
                <span class="form-hint">(Au - 6 caractères)</span>
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required>
<span class="form-hint">(Entre 8 et 15 car. : une majuscule, <br> une minuscule, un chiffre, car.
<br> spéciaux acceptés au - un)</span>            </div>

            <div class="form-group">
                <label for="confirm_password">Confirmez Password</label>
                <input type="password" id="confirm_password" name="confirm_password" required>
                <span class="form-hint">(Entre 8 et 15 car. : une majuscule, <br> une minuscule, un chiffre, car.
<br> spéciaux acceptés au - un)</span>            </div>

            <div class="form-group" style="text-align: left; margin: 25px 0;">
                <p style="font-size: 25px; margin-bottom: 1px; color: #000000; line-height: 1.5;">J'accepte que mes<br>données soient<br>conservées</p>
                <div style="display: flex; justify-content: center; gap: 30px;">
                    <label style="display: flex; align-items: center; cursor: pointer; font-size: 14px;">
                        <input type="radio" name="data_acceptance" value="yes" required style="margin-right: 8px; cursor: pointer;">
                        Oui
                    </label>
                    <label style="display: flex; align-items: center; cursor: pointer; font-size: 14px;">
                        <input type="radio" name="data_acceptance" value="no" required style="margin-right: 8px; cursor: pointer;">
                        Non
                    </label>
                </div>
            </div>
                
            <div class="form-group" style="display: flex; justify-content: center; margin: 30px 0;">
                <div class="g-recaptcha" data-sitekey="6LeIxAcTAAAAAJcZVRqyHh71UMIEGNQ_MXjiZKhI"></div>
            </div>
            
            <button type="submit" name="btn" class="submit-btn">Création</button>
            <button type="submit" name="btn" class="submit2-btn">Deja un compte ?</button>
        </form>
       

        <div class="login-link">
            Vous avez déjà un compte? <a href="#">Connectez-vous</a>
        </div>
    </div>
</body>
</html>