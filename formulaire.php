
      <h2>Formulaire</h2>
      <section>
        <form action="">
          <label for="nom">Nom</label>
          <input
            type="text"
            name="nom"
            id="nom"
            placeholder="Entrez votre nom"
          />
          <br />
          <br />
          <label for="prenom">Prenom</label>
          <input
            type="text"
            name="prenom"
            id="prenom"
            placeholder="Entrez votre prenom"
          />
          <br /><br />
          <label for="genre">Genre</label>
          <select name="genre" id="genre">
            <option value="Femme">Femme</option>
            <option selected="selected" value="Homme">Homme</option>
            <option value="autres">Autres</option>
          </select>
          <br /><br />
          <input type="radio" name="cadre" id="etudiant" />
          <label for="etudiant">etudiant</label>
          <input type="radio" name="cadre" id="prof" />
          <label for="prof">Enseignant</label>

          <input type="radio" name="cadre" id="autre" />
          <label for="autre">Autre</label>
          <br /><br />
          <p>Pourquoi vous voulez entrer dans notre entreprise</p>
          <textarea
            rows="20px"
            cols="50px"
            name="textearea"
            id=""
            placeholder="Saisissez vos justificatifs"
          ></textarea>
          <br><br>
          <input type="submit" value="Envoyer">
        </form>
      </section>
    </body>
  </html>
</html>