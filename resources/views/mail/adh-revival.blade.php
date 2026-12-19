@blaze

@use(Carbon\Carbon)

<style>
    @import url('https://fonts.googleapis.com/css2?family=Philosopher:ital,wght@0,400;0,700;1,400;1,700&display=swap');

    body {
        background-color: #eaecea;
        color: #1e1c1e;
        margin: 0;
        padding: 0;
    }

    .entete {
        display: flex;
        flex-direction: row;
        padding: 1em;
        margin-bottom: 2em;
    }

    .entete img {
        margin-right: 2em;
    }

    @media (prefers-color-scheme: dark) {
        body {
            background-color: #1e1c1e;
            color: #eaecea;
        }

        a {
            color: red;
        }
    }
</style>

<div class="entete"><img src="{{ $app_url }}/images/icons/logo.png" alt="logo des ATDC" width="30px" height="30px" />
    <div class="brand">Les Amis du Temps des Cerises</div>
</div>
<div>
    <p>{{ $member->gender == 'h' ? 'Cher adhérent' : ($member->gender == 'f' ? 'Chère adhérente' : 'Cher·ére adhérent·e') }}</p>
    <p>Vous savez certainement que l’association des Amis du Temps des Cerises dépend en grande partie des cotisations de ses adhérent·es
        pour l’organisation de ses évènements.Votre adhésion est donc très précieuse et nous espérons que les propositions qui vous sont
        faites satisfont votre curiosité tout au long de l’année.</p>
    <p>Votre adhésion annuelle arrive prochainement à échéance le {{ Carbon::parse($member->echeance) }} et nous espérons que vous nous renouvellerez votre soutien pour
        les 12 prochains mois. Le renouvellement de votre adhésion donnera du poids à notre association car le nombre d'adhérents pèse
        auprès de nos interlocuteurs et entretient la notoriété de l'ATDC.</p>
    <p>Vous pourrez ré-adhérer lors de votre participation à une prochaine rencontre-débat. Il vous est également possible d’adhérer à
        partir de la page <a href="https://amisdutempsdescerises/adhesion" target="_blank">Adhésion</a> de notre site sur laquelle plusieurs solutions vous sont proposées pour le règlement
        de votre cotisation.</p>
    <p>En espérant vous revoir régulièrement lors de nos rencontres-débat, recevez nos salutations militantes.</p>
</div>
