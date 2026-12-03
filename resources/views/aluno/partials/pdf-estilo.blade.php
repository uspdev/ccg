{{-- CSS dos PDFs de análise de currículo. Usado em aluno/pdf e curriculos/alunos-pdf. --}}
<style type="text/css" media="print">
    /**
        Set the margins of the page to 0, so the footer and the header
        can be of the full height and width !
     **/
    @page {
        margin: 2cm 2cm;
    }

    /** Define now the real margins of every page in the PDF **/
    body {
        position: fixed;
        top: 3cm;
    }

    /** Define the header rules **/
    header {
        position: fixed;
        top: 0cm;
        left: 0.2cm;
        right: 0cm;
        height: 2cm;

        /** Extra personal styles **/
        color: #13438D;
        line-height: 1.5cm;
    }

    /** Define the footer rules **/
    footer {
        position: fixed;
        top: 2cm;
        bottom: 0cm;
        left: 0.2cm;
        right: 0cm;
        height: 2cm;

        /** Extra personal styles **/
        color: #13438D;
        line-height: 1.5cm;
    }
</style>
