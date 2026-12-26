<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Member;
use Illuminate\Support\Facades\DB;

class MemberSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('members')->insert([
            'last_name' => "Eddy",
            'first_name' => "AGIC",
            'email' => "eddy.agic@gmail.com",
            'date' => "2026-06-19",
            'address' => "36 rue du Chemin Haut",
            'code' => "63730",
            'city' => "La Sauvetat"
        ]);
        DB::table('members')->insert([
            'last_name' => "Bernadette",
            'first_name' => "AIT LAHSEN",
            'email' => "nade51@yahoo.fr",
            'date' => "2026-09-18",
            'address' => "1 ter rue Ph. Glangeaud",
            'code' => "63000",
            'city' => "Clermont-Fd"
        ]);
        DB::table('members')->insert([
            'last_name' => "Anne-Marie",
            'first_name' => "ALLIBERT",
            'email' => "alibert.anne-marie@orange.fr",
            'date' => "2026-06-19",
            'address' => "60 A  rue de Nohanent",
            'code' => "63100",
            'city' => "Clermont-Fd"
        ]);
        DB::table('members')->insert([
            'last_name' => "Françoise",
            'first_name' => "ALVES",
            'email' => "francoisealves63@gmail.com",
            'date' => "2026-11-09",
            'address' => "14 rue Séverine",
            'code' => "63000",
            'city' => "Clermont-Fd"
        ]);
        DB::table('members')->insert([
            'last_name' => "Abdallah",
            'first_name' => "BADRA",
            'email' => "abdallah.badra@orange.fr",
            'date' => "2026-11-24",
            'address' => "1 impasse Gauguin",
            'code' => "63540",
            'city' => "Romagnat"
        ]);
        DB::table('members')->insert([
            'last_name' => "Danielle",
            'first_name' => "BADRA",
            'email' => "daniele.badra@wanadoo.fr",
            'date' => "2026-11-24",
            'address' => "1 impasse Gauguin",
            'code' => "63540",
            'city' => "Romagnat"
        ]);
        DB::table('members')->insert([
            'last_name' => "Elsa",
            'first_name' => "BADRA",
            'email' => "e.badra1994@gmail.com",
            'date' => "2026-11-24",
            'address' => "22 rue Poncillon",
            'code' => "63000",
            'city' => "Clermont-Fd"
        ]);
        DB::table('members')->insert([
            'last_name' => "Joëlle",
            'first_name' => "BASSO",
            'email' => "jolambasso@laposte.net",
            'date' => "2026-06-19",
            'address' => "14 Place Gilbert Gaillard",
            'code' => "63000",
            'city' => "Clermont-Fd"
        ]);
        DB::table('members')->insert([
            'last_name' => "Gilles",
            'first_name' => "BEAL",
            'email' => "gilles.beal63@orange.fr",
            'date' => "2026-06-19",
            'address' => "14 rue de Collonges",
            'code' => "63110",
            'city' => "Beaumont"
        ]);
        DB::table('members')->insert([
            'last_name' => "Dominique",
            'first_name' => "BELIN",
            'email' => "belindominique@outlook.fr",
            'date' => "2026-06-19",
            'address' => "",
            'code' => "",
            'city' => "Clermont-Fd"
        ]);
        DB::table('members')->insert([
            'last_name' => "Martine",
            'first_name' => "BELLEROSE",
            'email' => "martinebellerose@yahoo.fr",
            'date' => "2026-12-04",
            'address' => "5 rue Marcel Magard",
            'code' => "63170",
            'city' => "Pérignat-lès-Sarliève"
        ]);
        DB::table('members')->insert([
            'last_name' => "Marie Christine",
            'first_name' => "BELOUIN",
            'email' => "",
            'date' => "2026-12-17",
            'address' => "2 rue du Puy de Dôme",
            'code' => "63430",
            'city' => "Pont-du-Château"
        ]);
        DB::table('members')->insert([
            'last_name' => "Mhammed",
            'first_name' => "BENBAKKAR",
            'email' => "mhammed.benbakkar@aol.fr",
            'date' => "2026-11-10",
            'address' => "",
            'code' => "",
            'city' => "Cournon"
        ]);
        DB::table('members')->insert([
            'last_name' => "Jean-Claude",
            'first_name' => "BEURRIER",
            'email' => "jeanclaude.beurrier@free.fr",
            'date' => "2026-12-04",
            'address' => "9 avenue d’Italie",
            'code' => "63000",
            'city' => "Clermont-Fd"
        ]);
        DB::table('members')->insert([
            'last_name' => "Geneviève",
            'first_name' => "BINET",
            'email' => "binet.genevieve@gmail.com",
            'date' => "2026-06-19",
            'address' => "",
            'code' => "",
            'city' => "Clermont-Fd"
        ]);
        DB::table('members')->insert([
            'last_name' => "Marc",
            'first_name' => "BINET",
            'email' => "mpbinet63@gmail.com",
            'date' => "2026-06-19",
            'address' => "",
            'code' => "",
            'city' => "Clermont-Fd"
        ]);
        DB::table('members')->insert([
            'last_name' => "Joelle",
            'first_name' => "BION",
            'email' => "",
            'date' => "2026-06-19",
            'address' => "132 Bd André Boslo",
            'code' => "63270",
            'city' => "Vic-Le-Comte"
        ]);
        DB::table('members')->insert([
            'last_name' => "Pierre",
            'first_name' => "BOISSON",
            'email' => "pierrelempdes@gmail.com",
            'date' => "2026-06-19",
            'address' => "5 allée Racine",
            'code' => "63370",
            'city' => "Lempdes"
        ]);
        DB::table('members')->insert([
            'last_name' => "Adjia",
            'first_name' => "BONDU",
            'email' => "adjia.bondu@free.fr",
            'date' => "2026-06-19",
            'address' => "14 impasse Pasteur",
            'code' => "63400",
            'city' => "Chamalières"
        ]);
        DB::table('members')->insert([
            'last_name' => "Colette",
            'first_name' => "BOUDOU",
            'email' => "boudou.colette@free.fr",
            'date' => "2026-06-19",
            'address' => "13 rue des Écoles",
            'code' => "63450",
            'city' => "Saint-Amant-Tallende"
        ]);
        DB::table('members')->insert([
            'last_name' => "Jacques",
            'first_name' => "BOULOTON",
            'email' => "jacky.bouloton@free.fr",
            'date' => "2026-06-19",
            'address' => "16 B Bd Docteur Roche",
            'code' => "63130",
            'city' => "Royat"
        ]);
        DB::table('members')->insert([
            'last_name' => "Roselyne",
            'first_name' => "BOURGES",
            'email' => "roselyne.bourges15@gmail.com",
            'date' => "2026-05-21",
            'address' => "",
            'code' => "",
            'city' => "Clermont-Fd"
        ]);
        DB::table('members')->insert([
            'last_name' => "François",
            'first_name' => "BOURGOINT",
            'email' => "francois.bourgoint@wanadoo.fr",
            'date' => "2026-06-19",
            'address' => "",
            'code' => "",
            'city' => "Clermont-Fd"
        ]);
        DB::table('members')->insert([
            'last_name' => "Michelle",
            'first_name' => "BOUTIGNY",
            'email' => "",
            'date' => "2026-06-19",
            'address' => "9 rue Sully",
            'code' => "63100",
            'city' => "Clermont-Fd"
        ]);
        DB::table('members')->insert([
            'last_name' => "Fannie",
            'first_name' => "BRIGOU",
            'email' => "fanniebrigou@gmail.com",
            'date' => "2026-06-19",
            'address' => "3 rue de la Treille",
            'code' => "63000",
            'city' => "Clermont-Fd"
        ]);
        DB::table('members')->insert([
            'last_name' => "Sarah",
            'first_name' => "BUSSCHAERT",
            'email' => "sarah.busschaert@gmail.com",
            'date' => "2026-06-19",
            'address' => "",
            'code' => "",
            'city' => ""
        ]);
        DB::table('members')->insert([
            'last_name' => "Françoise",
            'first_name' => "CATHALA",
            'email' => "",
            'date' => "2026-06-19",
            'address' => "61 rue du Creux rouge",
            'code' => "63100",
            'city' => "Clermont-Fd"
        ]);
        DB::table('members')->insert([
            'last_name' => "Anne-Marie",
            'first_name' => "CAVALIER",
            'email' => "",
            'date' => "2026-12-04",
            'address' => "52 boulevard Lafayette",
            'code' => "63000",
            'city' => "Clermont-Fd"
        ]);
        DB::table('members')->insert([
            'last_name' => "Jacky",
            'first_name' => "CHABROL",
            'email' => "Jacky.chabrol@wanadoo.fr",
            'date' => "2026-06-19",
            'address' => "Fourgat",
            'code' => "",
            'city' => "Manglieu"
        ]);
        DB::table('members')->insert([
            'last_name' => "Mado",
            'first_name' => "CHAGNON",
            'email' => "mado.chagnon@gmail.com",
            'date' => "2026-06-19",
            'address' => "",
            'code' => "",
            'city' => ""
        ]);
        DB::table('members')->insert([
            'last_name' => "Bertrand",
            'first_name' => "CHAVAROCHE",
            'email' => "chavab@orange.fr",
            'date' => "2026-06-19",
            'address' => "63 av. Roger Bergougnan",
            'code' => "63000",
            'city' => "Clermont-Fd"
        ]);
        DB::table('members')->insert([
            'last_name' => "Alain",
            'first_name' => "CHEVARIN",
            'email' => "",
            'date' => "2026-06-19",
            'address' => "80 route anciens moulins",
            'code' => "63270",
            'city' => "Vic-Le-Comte"
        ]);
        DB::table('members')->insert([
            'last_name' => "Yves",
            'first_name' => "CHILLARD",
            'email' => "chily1@wanadoo.fr",
            'date' => "2026-06-19",
            'address' => "83 rue des Gardes",
            'code' => "63800",
            'city' => "Cournon"
        ]);
        DB::table('members')->insert([
            'last_name' => "Pierre",
            'first_name' => "COURTADE",
            'email' => "",
            'date' => "2026-06-19",
            'address' => "22 rue Eugène Gilbert",
            'code' => "63000",
            'city' => "Clermont-Fd"
        ]);
        DB::table('members')->insert([
            'last_name' => "Nicole",
            'first_name' => "COURTINE",
            'email' => "",
            'date' => "2026-06-19",
            'address' => "20 rue Abbé de l'Epée",
            'code' => "63000",
            'city' => "Clermont-Fd"
        ]);
        DB::table('members')->insert([
            'last_name' => "Jean",
            'first_name' => "DARPOUX",
            'email' => "",
            'date' => "2026-10-07",
            'address' => "9 rue Vercingétorix",
            'code' => "63170",
            'city' => "Pérignat-lès-Sarliève"
        ]);
        DB::table('members')->insert([
            'last_name' => "Nicole",
            'first_name' => "DARPOUX",
            'email' => "",
            'date' => "2026-10-07",
            'address' => "9 rue Vercingétorix",
            'code' => "63170",
            'city' => "Pérignat-lès-Sarliève"
        ]);
        DB::table('members')->insert([
            'last_name' => "Évelyne",
            'first_name' => "DAVY",
            'email' => "ev.davy@laposte.net",
            'date' => "2026-12-04",
            'address' => "7 place de Regensburg",
            'code' => "63000",
            'city' => "Clermont-Fd"
        ]);
        DB::table('members')->insert([
            'last_name' => "Marie-Madeleine",
            'first_name' => "DE GOER",
            'email' => "mm.degoer@laposte.net",
            'date' => "2026-06-19",
            'address' => "316 Chemin de Mur, Mezel",
            'code' => "63115",
            'city' => "Mur-sur-Allier"
        ]);
        DB::table('members')->insert([
            'last_name' => "Roger",
            'first_name' => "DENIER",
            'email' => "",
            'date' => "2026-10-21",
            'address' => "35 boulevard Côte Blatin",
            'code' => "63000",
            'city' => "Clermont-Fd"
        ]);
        DB::table('members')->insert([
            'last_name' => "Martine",
            'first_name' => "DESREUMAUX",
            'email' => "",
            'date' => "2026-06-19",
            'address' => "7 bis Bd Jean Jaures",
            'code' => "63000",
            'city' => "Clermont-Fd"
        ]);
        DB::table('members')->insert([
            'last_name' => "Fabienne",
            'first_name' => "DESSERRE",
            'email' => "desserre.fabienne@gmail.com",
            'date' => "2026-10-12",
            'address' => "7 rue Louis Mallet",
            'code' => "15000",
            'city' => "Aurillac"
        ]);
        DB::table('members')->insert([
            'last_name' => "Marie-Louise",
            'first_name' => "DOMPNIER",
            'email' => "",
            'date' => "2026-06-19",
            'address' => "6 rue Nungesser et Coli",
            'code' => "63000",
            'city' => "Clermont-Fd"
        ]);
        DB::table('members')->insert([
            'last_name' => "Christiane",
            'first_name' => "DREYER",
            'email' => "christiane.dreyer@orange.fr",
            'date' => "2026-10-12",
            'address' => "2 allée de l’Ouest",
            'code' => "63000",
            'city' => "Clermont-Fd"
        ]);
        DB::table('members')->insert([
            'last_name' => "Guy",
            'first_name' => "DUMOULIN",
            'email' => "dumg@wanadoo.fr",
            'date' => "2026-12-04",
            'address' => "6 rue de la Malodière",
            'code' => "63400",
            'city' => "Chamalières"
        ]);
        DB::table('members')->insert([
            'last_name' => "Jacqueline",
            'first_name' => "ESCARGUEL",
            'email' => "jacqueline.escarguel@laposte.net",
            'date' => "2026-06-19",
            'address' => "29 rue des Dômes",
            'code' => "63200",
            'city' => "Riom"
        ]);
        DB::table('members')->insert([
            'last_name' => "Robert",
            'first_name' => "ESCARGUEL",
            'email' => "",
            'date' => "2026-06-19",
            'address' => "29 rue des Dômes",
            'code' => "63200",
            'city' => "Riom"
        ]);
        DB::table('members')->insert([
            'last_name' => "Virginie",
            'first_name' => "ESPIRAT",
            'email' => "virginieespirat@gmail.com",
            'date' => "2026-06-19",
            'address' => "2 rue des Pradeaux",
            'code' => "63117",
            'city' => "Chauriat"
        ]);
        DB::table('members')->insert([
            'last_name' => "Marie-Hélène",
            'first_name' => "FABRE",
            'email' => "",
            'date' => "2026-11-10",
            'address' => "50 avenue Julien",
            'code' => "63000",
            'city' => "Clermont-Fd"
        ]);
        DB::table('members')->insert([
            'last_name' => "Mireille",
            'first_name' => "FAGOT NICOLET",
            'email' => "",
            'date' => "2026-11-10",
            'address' => "8 rue des meuniers",
            'code' => "63000",
            'city' => "Clermont-Fd"
        ]);
        DB::table('members')->insert([
            'last_name' => "Christiane",
            'first_name' => "FEVRE",
            'email' => "chrisfevre63@yahoo.fr",
            'date' => "2026-06-19",
            'address' => "7 rue de la Papeterie",
            'code' => "63400",
            'city' => "Chamalières"
        ]);
        DB::table('members')->insert([
            'last_name' => "Lisa",
            'first_name' => "FOA",
            'email' => "lisa.foa@orange.fr",
            'date' => "2026-11-10",
            'address' => "",
            'code' => "",
            'city' => "Clermont-Fd"
        ]);
        DB::table('members')->insert([
            'last_name' => "Bernadette",
            'first_name' => "FOUGEROUSE",
            'email' => "berfou63@hotmail.fr",
            'date' => "2026-11-10",
            'address' => "",
            'code' => "",
            'city' => "Chamalières"
        ]);
        DB::table('members')->insert([
            'last_name' => "Sylvie",
            'first_name' => "FROBERT",
            'email' => "sylvie63f@gmail.com",
            'date' => "2026-05-21",
            'address' => "",
            'code' => "",
            'city' => ""
        ]);
        DB::table('members')->insert([
            'last_name' => "Areski",
            'first_name' => "GAILLARD",
            'email' => "areskigaillard@gmail.com",
            'date' => "2026-06-19",
            'address' => "",
            'code' => "",
            'city' => "Clermont-Fd"
        ]);
        DB::table('members')->insert([
            'last_name' => "Chantal",
            'first_name' => "GASCUEL",
            'email' => "js.gascuel@63.sideral.fr",
            'date' => "2026-06-19",
            'address' => "Domaine des Raux",
            'code' => "63360",
            'city' => "Gerzat"
        ]);
        DB::table('members')->insert([
            'last_name' => "Jean François",
            'first_name' => "GODARD",
            'email' => "jf.g@wanadoo.fr",
            'date' => "2026-06-19",
            'address' => "6 rue garenne haute",
            'code' => "63830",
            'city' => "Durtol"
        ]);
        DB::table('members')->insert([
            'last_name' => "Bernard",
            'first_name' => "GRIFFON",
            'email' => "griffon.b@gmail.com",
            'date' => "2026-06-19",
            'address' => "34 rue de la Crouzille",
            'code' => "63000",
            'city' => "Clermont-Fd"
        ]);
        DB::table('members')->insert([
            'last_name' => "Marie Jo",
            'first_name' => "GRIFFON",
            'email' => "mjgriffon@outlook.fr",
            'date' => "2026-06-19",
            'address' => "34 rue de la Crouzille",
            'code' => "63000",
            'city' => "Clermont-Fd"
        ]);
        DB::table('members')->insert([
            'last_name' => "Jacques",
            'first_name' => "GUIEZE",
            'email' => "orouettejf@wanadoo.fr",
            'date' => "2026-06-19",
            'address' => "3 Imp. J-B Romeuf",
            'code' => "63130",
            'city' => "Royat"
        ]);
        DB::table('members')->insert([
            'last_name' => "Marie",
            'first_name' => "GUILLERMINET",
            'email' => "marieguiller@gmail.com",
            'date' => "2026-09-07",
            'address' => "",
            'code' => "",
            'city' => ""
        ]);
        DB::table('members')->insert([
            'last_name' => "Sylvie",
            'first_name' => "GUILLOT",
            'email' => "sylvie64.guillot@gmail.com",
            'date' => "2026-06-19",
            'address' => "17 ter rue Gay Lussac",
            'code' => "63000",
            'city' => "Clermont-Fd"
        ]);
        DB::table('members')->insert([
            'last_name' => "Jacques",
            'first_name' => "GUYOT",
            'email' => "guyot.jacques0573@orange.fr",
            'date' => "2026-06-19",
            'address' => "4 Chemin St Anne",
            'code' => "63730",
            'city' => "Plauzat"
        ]);
        DB::table('members')->insert([
            'last_name' => "Claire",
            'first_name' => "HAMANT",
            'email' => "claire.hamant63@gmail.com",
            'date' => "2026-06-19",
            'address' => "",
            'code' => "",
            'city' => ""
        ]);
        DB::table('members')->insert([
            'last_name' => "Alain",
            'first_name' => "HERBET",
            'email' => "aherbet@neuf.fr",
            'date' => "2026-06-19",
            'address' => "28 rue de la Prugne",
            'code' => "63540",
            'city' => "Romagnat"
        ]);
        DB::table('members')->insert([
            'last_name' => "Solange",
            'first_name' => "HERBET",
            'email' => "aherbet@club-internet.fr",
            'date' => "2026-06-19",
            'address' => "28 rue de la Prugne",
            'code' => "63540",
            'city' => "Romagnat"
        ]);
        DB::table('members')->insert([
            'last_name' => "Charles",
            'first_name' => "HORVATH",
            'email' => "charleshorvath@orange.fr",
            'date' => "2026-06-19",
            'address' => "86 rue du beau Soleil",
            'code' => "63000",
            'city' => "Clermont-Fd"
        ]);
        DB::table('members')->insert([
            'last_name' => "Marie",
            'first_name' => "ISOULET",
            'email' => "marie_isou@msn.com",
            'date' => "2026-06-19",
            'address' => "46 avenue Jean Jaurès",
            'code' => "63400",
            'city' => "Chamalières"
        ]);
        DB::table('members')->insert([
            'last_name' => "Mathieu",
            'first_name' => "IZOULET",
            'email' => "",
            'date' => "2026-06-19",
            'address' => "",
            'code' => "",
            'city' => "Clermont-Fd"
        ]);
        DB::table('members')->insert([
            'last_name' => "Daniel",
            'first_name' => "JOLYS",
            'email' => "dnljl@orange.fr",
            'date' => "2026-09-05",
            'address' => "15 rue de l'Echelon",
            'code' => "63119",
            'city' => "Chateaugay"
        ]);
        DB::table('members')->insert([
            'last_name' => "Wafa",
            'first_name' => "KARANACIRI",
            'email' => "wafakaranaciri63@gmail.com",
            'date' => "2026-06-19",
            'address' => "37 rue Pablo Neruda",
            'code' => "63000",
            'city' => "Clermont-Fd"
        ]);
        DB::table('members')->insert([
            'last_name' => "Carola",
            'first_name' => "KAUFMAN",
            'email' => "xaphi@orange.fr",
            'date' => "2026-06-19",
            'address' => "",
            'code' => "",
            'city' => "Clermont-Fd"
        ]);
        DB::table('members')->insert([
            'last_name' => "Georges",
            'first_name' => "LAGARDE",
            'email' => "",
            'date' => "2026-06-19",
            'address' => "39 rue Montcalm",
            'code' => "63000",
            'city' => "Clermont-Fd"
        ]);
        DB::table('members')->insert([
            'last_name' => "Catherine",
            'first_name' => "LANDIVIER",
            'email' => "c.landivier@wanadoo.fr",
            'date' => "2026-06-19",
            'address' => "108 avenue de Royat",
            'code' => "63400",
            'city' => "Chamalières"
        ]);
        DB::table('members')->insert([
            'last_name' => "Françoise",
            'first_name' => "LASCOLS",
            'email' => "francoise.lascols@gmail.com",
            'date' => "2026-09-18",
            'address' => "22 Avenue Vercingétorix",
            'code' => "63000",
            'city' => "Clermont-Fd"
        ]);
        DB::table('members')->insert([
            'last_name' => "Claire",
            'first_name' => "LASSONDE",
            'email' => "maloulassonde@gmail.com",
            'date' => "2026-12-01",
            'address' => "84 Bd Francois Mitterrand",
            'code' => "63000",
            'city' => "Clermont-Fd"
        ]);
        DB::table('members')->insert([
            'last_name' => "Marc",
            'first_name' => "LASSONDE",
            'email' => "marc.lassonde@gmail.com",
            'date' => "2026-12-01",
            'address' => "84 Bd Francois Mitterrand",
            'code' => "63000",
            'city' => "Clermont-Fd"
        ]);
        DB::table('members')->insert([
            'last_name' => "Françoise",
            'first_name' => "LAUMOND",
            'email' => "flaumond@hotmail.fr",
            'date' => "2026-10-12",
            'address' => "26 rue Kessler",
            'code' => "63100",
            'city' => "Clermont-Fd"
        ]);
        DB::table('members')->insert([
            'last_name' => "Michel",
            'first_name' => "LEJEAU",
            'email' => "michel.lejeau@gmail.com",
            'date' => "2026-06-19",
            'address' => "4 Allée du Parc",
            'code' => "63100",
            'city' => "Beaumont"
        ]);
        DB::table('members')->insert([
            'last_name' => "Michèle",
            'first_name' => "LEMAITRE",
            'email' => "michele.lemaitre-29@orange.fr",
            'date' => "2026-06-19",
            'address' => "",
            'code' => "",
            'city' => ""
        ]);
        DB::table('members')->insert([
            'last_name' => "Jean-Michel",
            'first_name' => "LICHERON",
            'email' => "jeanmichel.licheron@gmail.com",
            'date' => "2026-11-09",
            'address' => "",
            'code' => "",
            'city' => "Riom"
        ]);
        DB::table('members')->insert([
            'last_name' => "Christiane",
            'first_name' => "LOUBIER",
            'email' => "christianeloubier63@gmail.com",
            'date' => "2026-06-19",
            'address' => "",
            'code' => "",
            'city' => "Clermont-Fd"
        ]);
        DB::table('members')->insert([
            'last_name' => "Jean-Philippe",
            'first_name' => "MANGEON",
            'email' => "jp.mangeon@wanadoo.fr",
            'date' => "2026-06-19",
            'address' => "",
            'code' => "",
            'city' => "Clermont-Fd"
        ]);
        DB::table('members')->insert([
            'last_name' => "Monique",
            'first_name' => "MAZE",
            'email' => "maze.monique@orange.fr",
            'date' => "2026-06-19",
            'address' => "6 rue de Wailly",
            'code' => "63000",
            'city' => "Clermont-Fd"
        ]);
        DB::table('members')->insert([
            'last_name' => "Cathy",
            'first_name' => "MAZUEL",
            'email' => "cmazuel63@gmail.com",
            'date' => "2026-06-19",
            'address' => "1 place de Regensburg",
            'code' => "63000",
            'city' => "Clermont-Fd"
        ]);
        DB::table('members')->insert([
            'last_name' => "Philippe",
            'first_name' => "MEYNIER",
            'email' => "phmeynier@gmail.com",
            'date' => "2026-10-23",
            'address' => "",
            'code' => "",
            'city' => ""
        ]);
        DB::table('members')->insert([
            'last_name' => "Corinne",
            'first_name' => "MIALON",
            'email' => "comialon@gmail.com",
            'date' => "2026-09-05",
            'address' => "27 rue Philippe Lebon",
            'code' => "63000",
            'city' => "Clermont-Fd"
        ]);
        DB::table('members')->insert([
            'last_name' => "Anne-Marie",
            'first_name' => "MOLLET",
            'email' => "Anne-marie.mollet0031@orange.fr",
            'date' => "2026-06-19",
            'address' => "15 rue Roger Astier",
            'code' => "63170",
            'city' => "Aubière"
        ]);
        DB::table('members')->insert([
            'last_name' => "Émilie",
            'first_name' => "MORATA DUCLOS",
            'email' => "emilitante@laposte.net",
            'date' => "2026-06-19",
            'address' => "",
            'code' => "",
            'city' => "Clermont-Fd"
        ]);
        DB::table('members')->insert([
            'last_name' => "Véronique",
            'first_name' => "MOUTARDE",
            'email' => "veromoutarde@gmail.com",
            'date' => "2026-06-19",
            'address' => "27 Avenue des Cottages",
            'code' => "63000",
            'city' => "Clermont-Fd"
        ]);
        DB::table('members')->insert([
            'last_name' => "Anne-Marie",
            'first_name' => "ORLIAC",
            'email' => "Anne-marie.orliac@wanadoo.fr",
            'date' => "2026-06-19",
            'address' => "2 rue du Roc Blanc",
            'code' => "63400",
            'city' => "Chamalières"
        ]);
        DB::table('members')->insert([
            'last_name' => "Monika",
            'first_name' => "OTT",
            'email' => "monika.ott@wanadoo.fr",
            'date' => "2026-06-19",
            'address' => "1 chemin des Malettes",
            'code' => "63450",
            'city' => "Chanonat"
        ]);
        DB::table('members')->insert([
            'last_name' => "David",
            'first_name' => "PALLE",
            'email' => "davidpalle@proton.me",
            'date' => "2026-06-19",
            'address' => "15 av. du Puy de Dôme",
            'code' => "63000",
            'city' => "Clermont-Fd"
        ]);
        DB::table('members')->insert([
            'last_name' => "Anne-Marie",
            'first_name' => "PARENT",
            'email' => "anneloparent@gmail.com",
            'date' => "2026-06-19",
            'address' => "",
            'code' => "",
            'city' => "Clermont-Fd"
        ]);
        DB::table('members')->insert([
            'last_name' => "Thomas",
            'first_name' => "PASQUIER",
            'email' => "tpweb@mailbox.org",
            'date' => "2026-06-19",
            'address' => "6A rue de Chalonnax",
            'code' => "63100",
            'city' => "Clermont-Fd"
        ]);
        DB::table('members')->insert([
            'last_name' => "Sylvain",
            'first_name' => "PELLETIER",
            'email' => "sypel@free.fr",
            'date' => "2026-09-17",
            'address' => "",
            'code' => "",
            'city' => ""
        ]);
        DB::table('members')->insert([
            'last_name' => "Bernard",
            'first_name' => "PERRIAUX",
            'email' => "famperriaux@wanadoo.fr",
            'date' => "2026-06-19",
            'address' => "",
            'code' => "",
            'city' => ""
        ]);
        DB::table('members')->insert([
            'last_name' => "Hélène",
            'first_name' => "PERRIN",
            'email' => "pernhel@orange.fr",
            'date' => "2026-11-09",
            'address' => "",
            'code' => "",
            'city' => ""
        ]);
        DB::table('members')->insert([
            'last_name' => "Odile",
            'first_name' => "PESTRE",
            'email' => "odile.pestre@gmail.com",
            'date' => "2026-06-19",
            'address' => "",
            'code' => "63000",
            'city' => "Clermont-Fd"
        ]);
        DB::table('members')->insert([
            'last_name' => "Pierre",
            'first_name' => "POUGNET",
            'email' => "pierrepougnet63@gmail.com",
            'date' => "2026-06-19",
            'address' => "6 r de la Fontaine, Esbelin",
            'code' => "63580",
            'city' => "Vernet-La-Varenne"
        ]);
        DB::table('members')->insert([
            'last_name' => "Alain",
            'first_name' => "RAYNAUD",
            'email' => "alain.raynaud@gmail.com",
            'date' => "2026-06-19",
            'address' => "2 rue P. Curie Boissejour",
            'code' => "63122",
            'city' => "Ceyrat"
        ]);
        DB::table('members')->insert([
            'last_name' => "Alain",
            'first_name' => "ROLLAND",
            'email' => "afroland2@free.fr",
            'date' => "2026-12-04",
            'address' => "13 rue des Garennes",
            'code' => "63530",
            'city' => "Sayat"
        ]);
        DB::table('members')->insert([
            'last_name' => "Jean-Charles",
            'first_name' => "ROUSSEAU",
            'email' => "jc.karouso@yahoo.fr",
            'date' => "2026-06-19",
            'address' => "2 rue capitaine Diederich",
            'code' => "63170",
            'city' => "Aubière"
        ]);
        DB::table('members')->insert([
            'last_name' => "Jean-Louis",
            'first_name' => "ROUSSELY",
            'email' => "Jean-louis.roussely@orange.fr",
            'date' => "2026-06-19",
            'address' => "26 rue de Montjuzet",
            'code' => "63100",
            'city' => "Clermont-Fd"
        ]);
        DB::table('members')->insert([
            'last_name' => "Marie",
            'first_name' => "SAINT JOANIS",
            'email' => "marie.saint-joanis@wanadoo.fr",
            'date' => "2026-06-19",
            'address' => "24 avenue Vercingétorix",
            'code' => "63000",
            'city' => "Clermont-Fd"
        ]);
        DB::table('members')->insert([
            'last_name' => "Solange",
            'first_name' => "SALAT",
            'email' => "solange.salat@orange.fr",
            'date' => "2026-06-19",
            'address' => "4 rue Pierre Besset",
            'code' => "63000",
            'city' => "Clermont-Fd"
        ]);
        DB::table('members')->insert([
            'last_name' => "Christian",
            'first_name' => "SERRES",
            'email' => "christianserres63@orange.fr",
            'date' => "2026-06-19",
            'address' => "",
            'code' => "",
            'city' => "Clermont-Fd"
        ]);
        DB::table('members')->insert([
            'last_name' => "Marie-Pierre",
            'first_name' => "SINSARD",
            'email' => "mpsinsard@orange.fr",
            'date' => "2026-06-19",
            'address' => "",
            'code' => "",
            'city' => ""
        ]);
        DB::table('members')->insert([
            'last_name' => "Jean",
            'first_name' => "SIRY",
            'email' => "jsiry@orange.fr",
            'date' => "2026-06-19",
            'address' => "2 rue des Marronniers",
            'code' => "63380",
            'city' => "Villosanges"
        ]);
        DB::table('members')->insert([
            'last_name' => "Marie France",
            'first_name' => "TARAGNAT",
            'email' => "marie6309@laposte.net",
            'date' => "2026-06-19",
            'address' => "27 Mail d’Allagnat",
            'code' => "63000",
            'city' => "Clermont-Fd"
        ]);
        DB::table('members')->insert([
            'last_name' => "Mme",
            'first_name' => "TERRASSE",
            'email' => "",
            'date' => "2026-06-19",
            'address' => "13 imp. de la Condamine",
            'code' => "",
            'city' => "Clermont-Fd"
        ]);
        DB::table('members')->insert([
            'last_name' => "Thierry",
            'first_name' => "TERRASSE",
            'email' => "",
            'date' => "2026-06-19",
            'address' => "13 imp. de la Condamine",
            'code' => "",
            'city' => "Clermont-Fd"
        ]);
        DB::table('members')->insert([
            'last_name' => "Sonia",
            'first_name' => "THIEBAUD",
            'email' => "so.thiebaud@orange.fr",
            'date' => "2026-10-12",
            'address' => "",
            'code' => "",
            'city' => ""
        ]);
        DB::table('members')->insert([
            'last_name' => "Dominique",
            'first_name' => "TROISVILLE",
            'email' => "",
            'date' => "2026-06-19",
            'address' => "",
            'code' => "",
            'city' => "Clermont-Fd"
        ]);
        DB::table('members')->insert([
            'last_name' => "Alain",
            'first_name' => "TURI",
            'email' => "alain.turi@wanadoo.fr",
            'date' => "2026-06-19",
            'address' => "",
            'code' => "",
            'city' => "Clermont-Fd"
        ]);
        DB::table('members')->insert([
            'last_name' => "Isabelle",
            'first_name' => "VEDRINE",
            'email' => "isabelle.vedrine@wanadoo.fr",
            'date' => "2026-06-19",
            'address' => "",
            'code' => "",
            'city' => "Clermont-Fd"
        ]);
        DB::table('members')->insert([
            'last_name' => "Gislhaine",
            'first_name' => "VELARD",
            'email' => "gislhaine.velard@sfr.fr",
            'date' => "2026-06-19",
            'address' => "",
            'code' => "",
            'city' => "Clermont-Fd"
        ]);
        DB::table('members')->insert([
            'last_name' => "Patrick",
            'first_name' => "VELARD",
            'email' => "velardp@wanadoo.fr",
            'date' => "2026-06-19",
            'address' => "",
            'code' => "",
            'city' => "Clermont-Fd"
        ]);
        DB::table('members')->insert([
            'last_name' => "Isabelle",
            'first_name' => "VICENTE",
            'email' => "vicentedejour@cegetel.net",
            'date' => "2026-06-19",
            'address' => "6 r. Francis de Pressensé",
            'code' => "",
            'city' => "Clermont-Fd"
        ]);
        DB::table('members')->insert([
            'last_name' => "Patrick",
            'first_name' => "VIMONT",
            'email' => "pavimont@laposte.net",
            'date' => "2026-06-19",
            'address' => "",
            'code' => "",
            'city' => "Beaumont"
        ]);
        DB::table('members')->insert([
            'last_name' => "Vincent",
            'first_name' => "VIVIER",
            'email' => "vivier-vincent@gmail.com",
            'date' => "2026-06-19",
            'address' => "",
            'code' => "",
            'city' => ""
        ]);
    }
}
