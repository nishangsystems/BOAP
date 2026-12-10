@extends('admin.printable2')

@section('section')
    @php
        $fees = $fee ?? [];
        $programName = trim(($degree ?? '') . ' ' . ($program ?? ''));
        $referenceYear = $_year ?? substr((string) ($year ?? ''), -2);
        $referencePrefix = data_get($_program ?? null, 'prefix', '');
        $referenceSuffix = data_get($_program ?? null, 'suffix', '');
        $reference = ($appl->campus_id==5 ? 'BUIB' : 'BUIY') .'/AL' . $_year . '/' . ($_program->prefix??'') .'/'. ($_program->suffix??'') . ($matric_sn ?? '');
        $letterDate = \Illuminate\Support\Carbon::now()->locale('fr')->translatedFormat('d F Y');
        $lectureDate = !empty($start_of_lectures)
            ? \Illuminate\Support\Carbon::parse($start_of_lectures)->locale('fr')->translatedFormat('d F Y')
            : '';
    @endphp

    <div class="p-2 admission-letter">
        <section class="admission-letter-page">
            <div class="letter-reference mb-3">
                <div>Votre réf. ____________________</div>
                <div>Notre réf. <span class="placeholder">{{ $reference }}</span></div>
                <div>Date {{ $letterDate }}</div>
            </div>

            <div class="my-5 text-capitalize">
                <span>Cher <b class="placeholder">{{ $name ?? '' }}</b>,</span>
            </div>
            <div class="my-1">
                <span>Matricule {{ $matric ?? '' }}</span>
            </div>

            <div class="my-4 text-uppercase">
                <b>OFFRE D’ADMISSION</b>
            </div>

            <div class="my-1">
                À la suite de votre demande d’admission à
                <b class="placeholder">{{ $institution_name ?? 'Biaka University Institute of '. ($appl->campus_id == 5 ? 'Buea' : 'Yaounde') }}</b>,
                nous avons le plaisir de vous informer que vous êtes admis au programme de
                <b class="placeholder">{{ $programName }}</b>, pour la session
                <b class="placeholder">{{ $year ?? '' }}</b>. La formation se déroule à temps plein,
                en présentiel sur le campus.
            </div>

            <div class="my-3">
                <b>Frais de scolarité et d’inscription</b>
            </div>
            <div class="my-1">
                Pour les étudiants camerounais, l’admission est subordonnée au paiement des frais de scolarité
                de <b class="placeholder">{{ number_format((float) ($fees['amount'] ?? 0), 0, ',', ' ') }} FCFA</b>
                et des frais d’inscription de
                <b class="placeholder">{{ number_format((float) ($fees['registration'] ?? 0), 0, ',', ' ') }} FCFA</b>,
                soit un total de
                <b class="placeholder">{{ number_format((float) ($fees['amount'] ?? 0) + (float) ($fees['registration'] ?? 0), 0, ',', ' ') }} FCFA</b>.
                Le premier versement des frais de scolarité, d’un montant de
                <b class="placeholder">{{ number_format((float) ($fees['first_instalment'] ?? 0), 0, ',', ' ') }} FCFA</b>,
                doit être effectué auprès de la banque indiquée ci-dessous. Les frais d’inscription doivent être réglés sur le campus.
            </div>
            <div class="my-1">
                Les frais de scolarité pour les étudiants internationaux s’élèvent à
                <b class="placeholder">{{ ($fees['international_amount'] ?? 0) == 0 ? '1055 USD' : number_format((float) ($fees['international_amount'] ?? 0), 0, ',', ' ') }} </b>.
            </div>

            <div class="my-2">
                <b>Banque: <i class="text-uppercase">{{ array_key_exists('bank_name', $fee) ? $fee['bank_name'] : '----' }}</i></b><br>
                <b>Intitulé du compte: <i class="text-uppercase">{{ array_key_exists('bank_account_name', $fee) ? $fee['bank_account_name'] : '----' }}</i></b><br>
                <b>Numéro de compte: <i class="text-uppercase">{{ array_key_exists('bank_account_number', $fee) ? $fee['bank_account_number'] : '----' }}</i></b>
            </div>

            <div class="my-3">
                <b>Formalités d’inscription</b>
            </div>
            <div class="my-1">Lors de votre inscription, vous devez fournir les pièces suivantes :</div>
            <ul style="list-style-type: disc; margin-left: 2rem; padding-left: 2rem;">
                <li>Le justificatif de paiement des frais d’inscription.</li>
                <li>Les originaux de vos diplômes, attestations de résultats, relevés de notes et autres justificatifs académiques, à présenter au service de la scolarité.</li>
                <li>Les reçus attestant le paiement partiel ou intégral des frais de scolarité.</li>
            </ul>

            <div class="my-1">
                Votre admission pourra être annulée si vous ne présentez pas les pièces originales requises au moment
                de l’inscription ou si vous ne remplissez pas les conditions d’admission et d’inscription dans les deux
                mois suivant le début des cours.
            </div>
            <div class="my-1">
                Les inscriptions débutent après l’admission. Il est conseillé aux étudiants de régler leurs frais dès
                réception de la présente offre et de présenter leurs reçus au bureau des inscriptions.
            </div>
        </section>

        <section class="admission-letter-page admission-letter-page-last">
            <div class="my-1"><b>Début des cours le {{ $lectureDate }}</b></div>
            <div class="my-1"><b>N.B.</b></div>
            <ul style="list-style-type: disc; margin-left: 2rem; padding-left: 2rem;">
                <li>S’il est constaté à tout moment que vous ne détenez pas l’un des diplômes ou titres que vous avez déclaré avoir obtenus, votre admission sera immédiatement annulée.</li>
                <li>Seuls les étudiants dûment inscrits sont autorisés à assister aux cours.</li>
                <li>Les frais versés ne sont pas remboursables.</li>
            </ul>
        </section>
    </div>
@endsection

@section('style')
    <style>
        @page {
            size: A4 portrait;
        }

        .admission-letter {
            line-height: 1.5;
            font-size: medium;
        }

        .admission-letter-page {
            page-break-after: always;
        }

        .admission-letter-page-last {
            page-break-after: auto;
        }

        .placeholder {
            color: #000000;
            font-weight: bold;
        }
    </style>
@endsection
