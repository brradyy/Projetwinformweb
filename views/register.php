<h2>Inscription Stadium Company</h2>

<form action="index.php?action=doRegister" method="POST">
    <input type="text" name="pseudo" placeholder="Pseudo" required><br><br>
    <input type="text" name="email" placeholder="Email" required><br><br>
    
    <input type="password" id="mdp" name="mdp" placeholder="Mot de passe" required>
    <button type="button" onclick="toggleMdp()">Afficher</button><br><br>

    <button type="submit">S'inscrire</button>
    <a href="index.php?page=login"><button type="button">Retour</button></a>
</form>

<script>
function toggleMdp() {
    var x = document.getElementById("mdp");
    if (x.type === "password") {
        x.type = "text";
    } else {
        x.type = "password";
    }
}
</script>