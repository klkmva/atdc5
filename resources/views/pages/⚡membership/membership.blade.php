<div>
    <style>
        input[type="text"]
        {
            appearance: none;
            border: solid 1px #757575;
            border-radius: 2px;
            margin-right: 10px;
        }
        input[type="radio"]
        {
            margin-right: 5px;
        }
        form > div
        {
            padding: 10px;
        }
        .wero
        {
            float: inline-end;
            height: 80px;
            margin-inline-end: 40px;
        }
    </style>
    <div class="w-[95%] md:w-[80%] font-sans text-sm md:text-xl mx-auto" style="padding-block: 1lh !important;">
        <div>
            <p>Vous pouvez vous abonner à partir de cette page en remplissant le formulaire ci-dessous.
                Différents moyens de paiement vous sont proposés.</p>
            <p>Vos abonnements et vos dons constituent notre principale ressource.
                L'argent collecté couvre l'hébergement, le repas et, parfois, les frais de déplacement de nos conférenciers.</p>
            <p>Votre abonnement constitue également un précieux encouragement à la poursuite de notre activité.
                Il marque l'importance que vous attachez à notre mission d'éducation populaire.
                Tous les bénévoles de l'association vous remercient chaleureusement pour votre soutien.
            </p>
        </div>
        <div>
            <form class="p-4 mbs-5" action="">
                <div>
                    <label for="last_name">Nom* : </label>
                    <input type="text" name="last_name" value="" required />
                    <label for="first_name">Prénom : </label>
                    <input type="text" name="first_name" value="" />
                    <label for="mail">Email : </label>
                    <input type="text" name="mail" value="{{  $mail  }}" />
                    <label for="gender">Genre : </label>
                    <input type="radio" name="gender" id="f" value="f" />
                    <label for="f">Femme</label>
                    <input type="radio" name="gender" id="h" value="h" />
                    <label for="h">Homme</label>
                    <input type="radio" name="gender" id="x" value="x" />
                    <label for="x">Non genré</label>
                </div>
                <div>
                    <label for="address">Adresse : </label>
                    <input type="text" name="address" size="40">
                    <label for="code">Code postal : </label>
                    <input type="text" name="code" size="5">
                    <label for="city">Commune* : </label>
                    <input type="text" name="city" size="40">
                </div>
                <div>* Seul votre nom et votre commune de résidence sont obligatoires.</div>

                <fieldset class="p-4 border-zinc-700 dark:border-zinc-200 border rounded-sm mbs-4">
                    <legend class="px-1.25">Moyen de paiement</legend>
                    <div class="relative">
                        <input type="radio" name="payment" id="wero" value="wero" checked />
                        <label for="wero">Wero</label><img src="/images/icons/wero.png" alt="QR code Wero" class="wero"/>
                        <p class="text-sm ms-5">Scannez le QR Code ci-contre et indiquez <i>adhésion atdc</i> dans l'objet du paiement</p>
                    </div>
                    <div>
                        <input type="radio" name="payment" id="vir" value="vir" />
                        <label for="vir">Virement bancaire</label>
                        <p class="text-sm ms-5">Envoyez votre paiement à l'IBAN <b>FR76 1027 8116 0100 0206 8970 104</b> en indiquant <i>adhésion atdc</i>
                            suivi de votre nom dans le libellé du paiement.</p>
                    </div>
                    <div>
                        <input type="radio" name="payment" id="che" value="che" />
                        <label for="che">Chèque</label>
                        <p class="text-sm ms-5">Envoyez votre chèque, libellé à l'ordre des Amis du temps des cerise, à l'adresse</p>
                        <p class="text-sm ms-10">
                            Asssociation des Amis du temps des cerises<br />
                            17 rue Jean Richepin<br />
                            63000 Clermont-Ferrand
                        </p>
                        <p class="text-sm ms-5">Merci d'indiquer la mention <i>"Adhésion ATDC"</i> au dos du chèque.</p>
                    </div>
                </fieldset>
            </form>
        </div>
    </div>
</div>
