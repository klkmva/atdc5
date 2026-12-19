@blaze

@use('App\Models\Bulletin')
@use('App\Models\BulletinEvent')
@use('App\Models\BulletinNews')
@use('\Filament\Forms\Components\RichEditor\RichContentRenderer', 'render')

@props([
'bull_id' => 0,
])
@php
$bull = Bulletin::find($bull_id);
$rules = $bull->rules;
$events = $bull->events;
$counter = 0;
@endphp
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edition bulletin n°{{ $bull->number }}</title>
    <link rel="stylesheet" href="/css/editor.css">
    <script src="/js/editor.js" type="module"></script>
    <x-bull.css :bullid="$bull_id" />
    <x-bull.script :bullid="$bull_id" />
</head>

<body>
    <div class="page current" id="page1">
        <div class="entete1">
            <img src="images/bulletin/logo1.png" alt="" style="height: 3.8cm; position: relative; float: right;" />
            <div class="titre">
                <div class="brand">
                    Les Amis du Temps des Cerises
                </div>
                <div class="periode">{{ $bull->period }}</div>
                <div class="name">Bulletin N°{{ $bull->number }}</div>
            </div>
        </div>
        <x-bull.edito :title="$bull->edito_title" :text="$bull->edito_text" />
        <img src="images/bulletin/logo-clermont.png" style="position: absolute; bottom: var(--page-margin); left: var(--page-margin); height: 0.91cm">
    </div>

    <div class="page" id="page2">
        @for ($i=0; $i<min(2, sizeof($events)); $i++)
            <x-bull.event :bull_id="$bull->id" :event="$events[$i]" />
        @endfor
    </div>

    <div class="page" id="page3">
        @for ($i=2; $i<sizeof($events); $i++)
            <x-bull.event :bull_id="$bull->id" :event="$events[$i]" />
        @endfor
    </div>

    <div class="page" id="page4">
        <div class="huma">
            <div class="title">Conférences de notre partenaire Les Amis de l'Huma 63</div>
            <div>{{ render::make($bull->huma) }}</div>
        </div>
        <div class="adhesion" style="display: block !important">
            <h1>Bulletin d'adhésion aux Amis du Temps des Cerises</h1>
            <table style="margin-inline: auto; margin-bottom: 10px;">
                <tbody>
                    <tr>
                        <td class="fld">Adhésion étudiant/chômeur : <b>5€</b></td>
                        <td class="fld">Adhésion individuelle : <b>20€</b></td>
                    </tr>
                    <tr>
                        <td class="fld">Adhésion de soutien : <b>30€</b></td>
                        <td class="fld">Collectivité : <b>50€</b></td>
                    </tr>
                </tbody>
            </table>
            <table style="margin-inline: auto; margin-bottom: 10px; width: 90%;">
                <tbody>
                    <tr>
                        <td class="lbl">Nom et prénom</td>
                        <td class="fill">: ..................................................................................................................</td>
                    </tr>
                    <tr>
                        <td class="lbl">Adresse postale</td>
                        <td class="fill">: ..................................................................................................................</td>
                    </tr>
                    <tr>
                        <td class="lbl">Email</td>
                        <td class="fill">: ..................................................................................................................</td>
                    </tr>
                </tbody>
            </table>
        </div>
        <div class="asso">
            <img src="images/icons/qrcode.png" style="float: left; height: 100px;">
            <div class="name">
                Les Amis du temps des cerises
            </div>
            <div class="url">
                https://amisdutempsdescerises.org<br />
            </div>
            <div class="info">
                <p>Les conférences sont visibles sur notre site internet et directement sur YouTube.
                    Une question, un renseignement, des informations sur notre association ? :</p>
                <p style="text-align: center; font-weight: bold;">
                    <span class="material-symbols-outlined" style="vertical-align: bottom;">
                        mail
                    </span> contact@amisdutempsdescerises.org<br />
                    <img src="images/Instagram_Glyph_Gradient.svg" width="20px" height="20px" style="vertical-align: bottom;"> @amisdutempsdescerises
                </p>
            </div>
        </div>
    </div>

    <div id="edit_dial" class="dial"></div>
    <div id="buttons" class="dial" style="position: fixed; display: block; top: 0.2cm;">
        <div style="display: grid; grid-template-columns: 1fr 1fr; width: stretch; height: 1.5rem;">
            <button id="prev" disabled><</button>
            <button id="next">></button>
        </div>
        <div style="display: grid; grid-template-columns: 50% 50%; width: stretch; height: 1.5rem;">
            <button onclick="javascript:cancel()" style="font-size: 0.7em;">Annuler</button>
            <button style="font-size: 0.7em;">Sauvegarder</button>
        </div>
        <div style="display: grid; grid-template-columns: 100%; width: stretch; height: 1.5rem;">
            <button onclick="window.print()" style="font-size: 0.7em;">Imprimer</button>
        </div>
    </div>

    <form id="frm" style="display: none;">
        <input type="text" name="rules" />
    </form>
</body>

</html>
