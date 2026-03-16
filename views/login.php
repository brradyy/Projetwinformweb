<h2>Connexion</h2>

<?php if(isset($erreur)) echo "<p style='color:red'>$erreur</p>"; ?>

<form action="index.php?page=login" method="POST">
    <input type="text" name="email" placeholder="Email ou Identifiant" required><br><br>
    
    <input type="password" id="mdp_login" name="mdp" placeholder="Mot de passe" required>
    <button type="button" onclick="toggleMdpLogin()">Afficher</button><br><br>

    <button type="submit">Se connecter</button>
</form>

<p>Pas encore de compte ? 
    <a href="index.php?page=register"><button type="button">S'inscrire</button></a>
</p>

<script>
function toggleMdpLogin() {
    var x = document.getElementById("mdp_login");
    x.type = (x.type === "password") ? "text" : "password";
}
</script>