
<?php
/* Bunion / ortopas / fisiorest: dedicated why-sections (no return — the shared
   review system still runs afterwards). Other products are untouched. */
if ( function_exists( 'noriks_is_type' ) ) {
    if ( noriks_is_type( 'bunion' ) ) {
        get_template_part( 'template_parts/product-bottom/why-bunion' );
    } elseif ( noriks_is_type( 'ortopas' ) ) {
        get_template_part( 'template_parts/product-bottom/why-ortopas' );
    } elseif ( noriks_is_type( 'fisiorest' ) ) {
        get_template_part( 'template_parts/product-bottom/why-fisiorest' );
    } elseif ( noriks_is_type( 'norikshers' ) ) {
        get_template_part( 'template_parts/product-bottom/why-norikshers' );
    } elseif ( noriks_is_type( 'kompresijske-nogavice' ) ) {
        get_template_part( 'template_parts/product-bottom/why-kompresijske' );
    } elseif ( noriks_is_type( 'leakboxers' ) ) {
        get_template_part( 'template_parts/product-bottom/why-leakboxers' );
    } elseif ( noriks_is_type( 'kompresijske-majice' ) ) {
        get_template_part( 'template_parts/product-bottom/why-kompresijske-majice' );
    } elseif ( noriks_is_type( 'ortopedski-jastuk' ) ) {
        get_template_part( 'template_parts/product-bottom/why-ortopedski-jastuk' );
    } elseif ( noriks_is_type( 'cloath' ) ) {
        get_template_part( 'template_parts/product-bottom/why-cloath' );
    } elseif ( noriks_is_type( 'cloud' ) ) {
        get_template_part( 'template_parts/product-bottom/why-cloud' );
    } elseif ( noriks_is_type( 'hyd' ) ) {
        get_template_part( 'template_parts/product-bottom/why-hyd' );
    } elseif ( noriks_is_type( 'snug' ) ) {
        get_template_part( 'template_parts/product-bottom/why-snug' );
    } elseif ( noriks_is_type( 'kompwom' ) ) {
        get_template_part( 'template_parts/product-bottom/why-kompwom' );
    } elseif ( noriks_is_type( 'bowl' ) ) {
        get_template_part( 'template_parts/product-bottom/why-bowl' );
    } elseif ( noriks_is_type( 'mamabelt' ) ) {
        get_template_part( 'template_parts/product-bottom/why-mamabelt' );
    } elseif ( noriks_is_type( 'winecooler' ) ) {
        get_template_part( 'template_parts/product-bottom/why-winecooler' );
    } elseif ( noriks_is_type( 'pal' ) ) {
        get_template_part( 'template_parts/product-bottom/why-pal' );
    } elseif ( noriks_is_type( 'red' ) ) {
        get_template_part( 'template_parts/product-bottom/why-red' );
    } elseif ( noriks_is_type( 'kneeheat' ) ) {
        get_template_part( 'template_parts/product-bottom/why-kneeheat' );
    } elseif ( noriks_is_type( 'slabproof' ) ) {
        get_template_part( 'template_parts/product-bottom/why-slabproof' );
    } elseif ( noriks_is_type( 'tradesman' ) ) {
        get_template_part( 'template_parts/product-bottom/why-tradesman' );
    } elseif ( noriks_is_type( 'shiftclog' ) ) {
        get_template_part( 'template_parts/product-bottom/why-shiftclog' );
    } elseif ( noriks_is_type( 'shapeshorts' ) ) {
        get_template_part( 'template_parts/product-bottom/why-shapeshorts' );
    } elseif ( noriks_is_type( 'tank' ) ) {
        get_template_part( 'template_parts/product-bottom/why-tank' );
    } elseif ( noriks_is_type( 'utilitypants' ) ) {
        get_template_part( 'template_parts/product-bottom/why-utilitypants' );
    } elseif ( noriks_is_type( 'puretitan' ) ) {
        get_template_part( 'template_parts/product-bottom/why-puretitan' );
    } elseif ( noriks_is_type( 'gordura' ) ) {
        get_template_part( 'template_parts/product-bottom/why-gordura' );
    } elseif ( noriks_is_type( 'leash' ) ) {
        get_template_part( 'template_parts/product-bottom/why-leash' );
    } elseif ( noriks_is_type( 'kneesleeve' ) ) {
        get_template_part( 'template_parts/product-bottom/why-kneesleeve' );
    } elseif ( noriks_is_type( 'grandpa' ) ) {
        get_template_part( 'template_parts/product-bottom/why-grandpa' );
    } elseif ( noriks_is_type( 'straw' ) ) {
        get_template_part( 'template_parts/product-bottom/why-straw' );
    } elseif ( noriks_is_type( 'slim' ) ) {
        get_template_part( 'template_parts/product-bottom/why-slim' );
    } elseif ( noriks_is_type( 'kneefix' ) ) {
        get_template_part( 'template_parts/product-bottom/why-kneefix' );
    } elseif ( noriks_is_type( 'controlpro' ) ) {
        get_template_part( 'template_parts/product-bottom/why-controlpro' );
    } elseif ( noriks_is_type( 'kidsnest' ) ) {
        get_template_part( 'template_parts/product-bottom/why-kidsnest' );
    }
}
?>
<?php
if (  has_term( array( 'startovaci-balicek','orto-starter', 'paketo-ekkinisis', 'starter-pack' ), 'product_cat', get_the_id() )  )   :
?>



<section  class="why-section">
  <div style="max-width: 1440px;" class="container why-container">

    <!-- Left Video -->
    <div class="why-col">
      <div class="video-wrapper">
          <img style="" src="https://noriks.com/gr/wp-content/uploads/2026/02/starter-1_Gr.png">
      </div>
    </div>

   <!-- Right Content -->
<div class="why-col why-content">
  <h2 style="color: #222; text-align:left; margin-left: 20px; font-family: 'Barlow', sans-serif; color:#222223;">
ΓΙΑΤΙ ΟΙ ΑΝΘΡΩΠΟΙ ΕΠΙΛΕΓΟΥΝ ΤΟ STARTER PACK;
  </h2>

  <div style="margin-left: 20px;" class="why-point">
    <p style="font-style: italic; line-height: 1.2;">
      <strong>«Το πήρα γιατί δεν ήμουν σίγουρος αν θα μου ταιριάζει.»</strong>
      <span style="font-weight:normal;">Νίκος - Θεσσαλονίκη</span>
    </p>
    <p class="description">
Πολλοί πελάτες ξεκινούν με το starter pack επειδή θέλουν πρώτα να δουν πώς εφαρμόζει και πώς φοριέται το NORIKS. Ένα t-shirt και ένα μποξεράκι αρκούν για να αποφασίσουν χωρίς μεγάλη επένδυση.
    </p>
  </div>

  <div style="margin-left: 20px;" class="why-point">
    <p style="font-style: italic; line-height: 1.2;">
      <strong>«Μετά την πρώτη φορά που το φόρεσα, παρήγγειλα αμέσως κι άλλα.»</strong>
      <span style="font-weight:normal;">Κώστας - Πάτρα</span>
    </p>
    <p class="description">
Περισσότερο από το 95% των πελατών παραγγέλνει ξανά μετά το starter pack. Όχι επειδή το είχαν σχεδιάσει, αλλά επειδή από την πρώτη κιόλας μέρα νιώθουν τη διαφορά στην εφαρμογή, την άνεση και την ποιότητα.
    </p>
  </div>

  <div style="margin-left: 20px;" class="why-point">
    <p style="font-style: italic; line-height: 1.2;">
      <strong>«Το υλικό και η εφαρμογή με έπεισαν.»</strong>
      <span style="font-weight:normal;">Γιώργος - Αθήνα</span>
    </p>
    <p class="description">
Το μπλουζάκι και τα μποξεράκια είναι μαλακά, ελαφριά και ευχάριστα στο δέρμα. Το starter pack είναι ο πιο συχνός λόγος που το NORIKS γίνεται γρήγορα μέρος της καθημερινής γκαρνταρόμπας.
    </p>
  </div>
</div>

    
    
    
    

  </div>
</section>



<section style="background: white;" class="why-section">
   <div style="max-width: 1440px;" class="container why-container">

    <!-- Left Video -->
    <div class="why-col">
      <div class="video-wrapper">
           <img style="" src="https://noriks.com/gr/wp-content/uploads/2026/02/starter-2_gr.png">
      </div>
    </div>

    <!-- Right Content -->
    <div class="why-col why-content">
      <h2 style="color: #222; text-align:left; margin-left: 20px; font-family: 'Barlow', sans-serif; color:#222223;">
ΣΥΝΔΥΑΣΜΟΣ ΠΟΥ ΦΟΡΑΙΣ ΚΑΘΕ ΜΕΡΑ

      </h2>

      <div style="margin-left: 20px;" class="why-point">
        <p><strong>Σχεδιασμένα για ολοήμερη άνεση


</strong></p>
        <p class="description">Το μπλουζάκι και τα μποξεράκια είναι φτιαγμένα για φόρεμα από το πρωί μέχρι το βράδυ, χωρίς ρυθμίσεις και δυσφορία. Όλα μένουν στη θέση τους, δεν σφίγγουν και επιτρέπουν ελεύθερη κίνηση όλη μέρα.


</p>
      </div>

      <div style="margin-left: 20px;" class="why-point">
        <p><strong>Εφαρμογή που συνεργάζεται με το σώμα


</strong></p>
        <p class="description">Η εφαρμογή του μπλουζακιού αναδεικνύει το πάνω μέρος του σώματος, ενώ τα μποξεράκια παρέχουν αρκετό χώρο και σταθερότητα χωρίς να ανεβαίνουν. Το αποτέλεσμα είναι μια σίγουρη, χαλαρή αίσθηση και περιποιημένη εμφάνιση σε κάθε περίσταση.

</p>
      </div>

   <div style="margin-left: 20px;" class="why-point">
  <p><strong>Ποιότητα που νιώθεις από την πρώτη στιγμή</strong></p>
  <p class="description">
Τα υλικά είναι μαλακά, διαπνέοντα και ευχάριστα στο δέρμα, χωρίς να χάνουν το σχήμα τους μετά το πλύσιμο. Από την πρώτη κιόλας φορά γίνεται ξεκάθαρο γιατί αυτός ο συνδυασμός γίνεται γρήγορα μέρος της καθημερινής γκαρνταρόμπας.
  </p>
</div>

      
      
      
    </div>

  </div>
</section>






<section class="why-section">
   <div style="max-width: 1440px;" class="container why-container">

    <!-- Left Video -->
    <div class="why-col">
      <div class="video-wrapper">
          <img style="" src="https://noriks.com/gr/wp-content/uploads/2026/02/starter-3_gr.png">
      </div>
    </div>

    <!-- Right Content -->
    <div class="why-col why-content">
      <h2 style="color: #222; text-align:left; margin-left: 20px; font-family: 'Barlow', sans-serif; color:#222223;">
Η ΠΙΟ ΕΥΚΟΛΗ ΚΑΙ ΑΣΦΑΛΗΣ ΑΡΧΗ
      </h2>

      <div style="margin-left: 20px;" class="why-point">
        <p><strong>Ελάχιστο ρίσκο


</strong></p>
        <p class="description">Γιατί σας επιτρέπει να γνωρίσετε την ποιότητα χωρίς μεγάλη επένδυση. Αντί να αγοράσετε πολλά κομμάτια εκ των προτέρων, παίρνετε ένα μπλουζάκι και ένα μποξεράκι - ακριβώς αρκετά για να δείτε πώς εφαρμόζουν, πώς φοριούνται και ποιο είναι το υλικό.

</p>
      </div>

      <div style="margin-left: 20px;" class="why-point">
        <p><strong>Ο τέλειος τρόπος να ξεκινήσετε


</strong></p>
        <p class="description">Το πακέτο εκκίνησης δημιουργήθηκε ως πρώτη εμπειρία, όχι ως απόθεμα. Είναι διαθέσιμο μόνο μία φορά ανά πελάτη σε ειδική τιμή, ώστε η απόφαση να είναι απλή και χωρίς δεύτερη σκέψη.


</p>
      </div>

      <div style="margin-left: 20px;" class="why-point">
        <p><strong>Μια εμπειρία στην οποία επιστρέφετε


</strong></p>
        <p class="description">Οι περισσότεροι άνδρες μένουν στη NORIKS γιατί αναγνωρίζουν τη διαφορά στην εφαρμογή, την άνεση και την ποιότητα. Αλλά το πρώτο βήμα είναι ακριβώς αυτό - ελάχιστο ρίσκο, καθαρή εντύπωση.
</p>
      </div>
    </div>

  </div>
</section>



<?php endif; ?>







<?php
if (  has_term( array( 'orto-majice', 'orto-majice', 'mplouzoakia', 't-shirts', 'mplouzoakia-mavro', 'orto-majica-darila' ), 'product_cat', get_the_id() )  ||  has_term( array('sady', 'set', 'seta', 'bundles'), 'product_cat', get_the_id() )) :
?>
    <?php // Nove sekcije (2026-10-28); pogoj ostaja nespremenjen.
    include get_template_directory() . '/template_parts/product-bottom/why-majice.php'; ?>
<?php endif; ?>







<!-- here we include new file BOXERIRICE-->

<?php if ( has_term( array( 'orto-starter2', 'orto-bokserice', 'mpoxerakia', 'boxers', 'mpoxer' ), 'product_cat', get_the_ID() )  && !has_term( 'black-friday', 'product_cat', get_the_ID() ) ): ?>
    <?php // Nove sekcije (2026-10-28); pogoj ostaja nespremenjen.
    include get_template_directory() . '/template_parts/product-bottom/why-bokserice.php'; ?>
<?php endif; ?>

<!-- end BOXERICE -->






<style>
    .most-popular {

        padding-top: 20px;

    }
</style>












  <style>

      .comparison-section-gray  {
         border-radius: 5px;
        }

      .comparison-intro-gray  {
           margin-bottom: 0;
        }

  </style>
  <div  style="background: #f9f9f9; padding-top: 30px;" >
<section style="background: #f9f9f9; max-width: 1440px;" class="comparison-section comparison-section-gray">
    <div style="background: #f9f9f9;padding: 0;padding-left: 10px;
    padding-right: 10px;" class="comparison-intro comparison-intro-gray ">
      <!--<h4 style="" class="highlight"><?php echo get_field("singlepp_content_standard_reviews_t1","options"); ?></h4>-->
      <h1 style="color:black;     margin-bottom: 4px;">

          <?php if ( function_exists('noriks_is_type') && noriks_is_type('tank') ): ?>Δεν είστε οι μόνες που βαρεθήκατε τις τιράντες που κόβουν τους ώμους.<?php elseif ( function_exists('noriks_is_type') && noriks_is_type('utilitypants') ): ?>Δεν είστε οι μόνοι που χρειάζεστε παντελόνι εργασίας που αντέχει όλη μέρα.<?php elseif ( function_exists('noriks_is_type') && noriks_is_type('puretitan') ): ?>Δεν είστε οι μόνοι που βαρεθήκατε να τρίβετε καμένα φαγητά και να αγοράζετε νέο τηγάνι κάθε δύο χρόνια.<?php elseif ( function_exists('noriks_is_type') && noriks_is_type('gordura') ): ?>Δεν είστε οι μόνες που ψάχνετε κορμάκι που δεν φαίνεται κάτω από τα ρούχα.<?php elseif ( function_exists('noriks_is_type') && noriks_is_type('grandpa') ): ?>Δεν είστε οι μόνοι που κρυώνουν στην πίστα – και που αγαπούν ένα καλό αστείο.<?php elseif ( function_exists('noriks_is_type') && noriks_is_type('straw') ): ?>Δεν είστε οι μόνοι που δεν ξέρουν τι θα πιουν όταν η βρύση σταματήσει να βγάζει καθαρό νερό.<?php elseif ( function_exists('noriks_is_type') && noriks_is_type('leash') ): ?>Δεν είστε οι μόνοι με κινητό που έπεσε, ξεχάστηκε στο τραπέζι ή χάθηκε στον συνωστισμό.<?php elseif ( function_exists('noriks_is_type') && noriks_is_type('kneesleeve') ): ?>Δεν είστε οι μόνοι που θέλετε περισσότερη σταθερότητα στα γόνατα στην προπόνηση.<?php elseif ( function_exists('noriks_is_type') && noriks_is_type('shapeshorts') ): ?>Δεν είστε ο μόνος που το πουκάμισο και το μπλουζάκι δεν κάθονται καλά λόγω κοιλιάς.<?php elseif ( function_exists('noriks_is_type') && noriks_is_type('shiftclog') ): ?>Δεν είστε οι μόνοι που οι πατούσες τους καίνε μετά από μια μεγάλη βάρδια.<?php elseif ( function_exists('noriks_is_type') && noriks_is_type('slim') ): ?>Δεν είστε η μόνη που ψάχνει μια λεία γραμμή κάτω από τα ρούχα.<?php elseif ( function_exists('noriks_is_type') && noriks_is_type('tradesman') ): ?>Δεν είστε ο μόνος που τα πόδια του ανυπομονούν για ξεκούραση μετά από μια ολόκληρη βάρδια με μπότες εργασίας.<?php elseif ( function_exists('noriks_is_type') && noriks_is_type('slabproof') ): ?>Δεν είστε οι μόνοι που τα πόδια τους καίγονται μετά από μια ολόκληρη βάρδια όρθιοι.<?php elseif ( function_exists('noriks_is_type') && noriks_is_type('fisiorest') ): ?>

          

          Δεν είσαι ο μόνος που ψάχνει ανακούφιση από την ένταση στον αυχένα.

          <?php elseif ( function_exists('noriks_is_type') && noriks_is_type('bunion') ): ?>

          

          Δεν είσαι ο μόνος που ψάχνει ανακούφιση από τον πόνο στο κότσι.

          <?php elseif ( function_exists('noriks_is_type') && noriks_is_type('ortopas') ): ?>

          

          Δεν είσαι ο μόνος που ψάχνει ανακούφιση για τη μέση.

          <?php elseif ( function_exists('noriks_is_type') && noriks_is_type('kompresijske-nogavice') ): ?>

          

          Δεν είσαι ο μόνος που ψάχνει τις τέλειες κάλτσες συμπίεσης.

          <?php elseif ( function_exists('noriks_is_type') && noriks_is_type('bokserice') ): ?>

          

          Δεν είσαι ο μόνος που ψάχνει τα τέλεια μπόξερ.

          <?php elseif ( function_exists('noriks_is_type') && noriks_is_type('norikshers') ): ?>

          Δεν είστε μόνη στην αναζήτηση λείου δέρματος χωρίς ρυτίδες.

          <?php elseif ( function_exists('noriks_is_type') && noriks_is_type('leakboxers') ): ?>

          Δεν είστε ο μόνος που αναζητά αξιόπιστη προστασία από τις διαρροές ούρων.

          <?php elseif ( function_exists('noriks_is_type') && noriks_is_type('kompresijske-majice') ): ?>

          Δεν είστε ο μόνος που αναζητά πιο κομψή σιλουέτα και καλύτερη στάση σώματος.

          <?php elseif ( function_exists('noriks_is_type') && noriks_is_type('ortopedski-jastuk') ): ?>

          Δεν είστε ο μόνος που αναζητά κάθισμα χωρίς πόνο.

          <?php elseif ( function_exists('noriks_is_type') && noriks_is_type('controlpro') ): ?>Δεν είστε ο μόνος που οι ασκήσεις Kegel δεν του απέδωσαν.
          <?php elseif ( function_exists('noriks_is_type') && noriks_is_type('kneefix') ): ?>

           Δεν είστε ο μόνος που ψάχνει πιο σταθερό γόνατο.

          <?php elseif ( function_exists('noriks_is_type') && noriks_is_type('controlpro') ): ?>Χιλιάδες άνδρες χρησιμοποιούν ήδη το NORIKS ControlPro — πραγματική αντίσταση αντί για σφίξιμο στο κενό.
          <?php elseif ( function_exists('noriks_is_type') && noriks_is_type('kneefix') ): ?>Χιλιάδες πελάτες φορούν ήδη τον νάρθηκα NORIKS KneeFix για πιο σταθερό γόνατο – στις σκάλες, στη βόλτα και στην παρατεταμένη ορθοστασία.<?php elseif ( function_exists('noriks_is_type') && noriks_is_type('kidsnest') ): ?>

          Δεν είστε οι μόνοι που αναζητούν ήρεμο παιδικό ύπνο.

          <?php elseif ( function_exists('noriks_is_type') && noriks_is_type('winecooler') ): ?>

          Δεν είστε οι μόνοι που το κρασί τους ζεσταίνεται πολύ γρήγορα στο ποτήρι.

          <?php elseif ( !has_term( array( 'bokserice', 'bokserice-sastavi-paket', 'boxerky', 'mpoxerakia', 'boxers', 'boxerakia' ), 'product_cat', get_the_ID() ) ): ?>

          <?php echo get_field("singlepp_content_standard_reviews_t2","options"); ?>

          <?php else: ?>

          Nisi sam u potrazi za savršenim boksericama.

          <?php endif; ?>


          </h1>
    <p class="note" style="color: black; margin-top: 0px; margin-bottom: 5px;"><?php if ( function_exists('noriks_is_type') && noriks_is_type('tank') ): ?>Χιλιάδες γυναίκες φορούν ήδη το τοπ NORIKS Comfort – ενσωματωμένο σουτιέν χωρίς μπανέλα, φαρδιές απαλές τιράντες και χωρίς γραμμές σουτιέν.<?php elseif ( function_exists('noriks_is_type') && noriks_is_type('utilitypants') ): ?>Χιλιάδες μάστορες φορούν ήδη το NORIKS UtilityPants – ελαστικό προς 4 κατευθύνσεις, αδιάβροχο και με 10 τσέπες για ολόκληρη την εργάσιμη μέρα.<?php elseif ( function_exists('noriks_is_type') && noriks_is_type('puretitan') ): ?>Χιλιάδες πελάτες μαγειρεύουν ήδη με το τηγάνι NORIKS PureTitan – 100% καθαρό τιτάνιο χωρίς επίστρωση, σφυρήλατη επιφάνεια στην οποία δεν κολλάει το φαγητό.<?php elseif ( function_exists('noriks_is_type') && noriks_is_type('gordura') ): ?>Χιλιάδες πελάτισσες φορούν ήδη το NORIKS ShapeBody κάτω από τα καθημερινά τους ρούχα.<?php elseif ( function_exists('noriks_is_type') && noriks_is_type('grandpa') ): ?>Χιλιάδες σκιέρ φορούν ήδη τη μάσκα NORIKS Grandpa – φλις εσωτερικά, χωρίς θόλωμα στα γυαλιά και ένα πρόσωπο που κάνει όλους να γυρίζουν να ξανακοιτάξουν.<?php elseif ( function_exists('noriks_is_type') && noriks_is_type('straw') ): ?>Χιλιάδες οικογένειες έχουν ήδη ένα καλαμάκι-φίλτρο NORIKS στο συρτάρι, στο αυτοκίνητο και στο σακίδιο – φιλτράρει έως 0,01 μικρά, χωρίς ρεύμα και χωρίς ημερομηνία λήξης.<?php elseif ( function_exists('noriks_is_type') && noriks_is_type('leash') ): ?>Χιλιάδες πελάτες χρησιμοποιούν ήδη το NORIKS Leash – το κινητό μένει συνδεδεμένο μαζί σας, στην πόλη, στη συναυλία και στο νερό.<?php elseif ( function_exists('noriks_is_type') && noriks_is_type('kneesleeve') ): ?>Χιλιάδες αθλητές προπονούνται ήδη με τις επιγονατίδες NORIKS KneeSleeve – στοχευμένη συμπίεση, αντιολισθητική σιλικόνη και πλέξη που αναπνέει.<?php elseif ( function_exists('noriks_is_type') && noriks_is_type('shapeshorts') ): ?>Χιλιάδες άνδρες φορούν ήδη το NORIKS ShapeShorts – σορτς συμπίεσης με ψηλή μέση για πιο επίπεδη κοιλιά κάτω από τα ρούχα.<?php elseif ( function_exists('noriks_is_type') && noriks_is_type('shiftclog') ): ?>Χιλιάδες πελάτες φορούν ήδη τα σαμπό NORIKS ShiftClog – ελαφριά, με μαλακή σόλα και φαρδύ μπροστινό μέρος.<?php elseif ( function_exists('noriks_is_type') && noriks_is_type('slim') ): ?>Χιλιάδες γυναίκες φορούν ήδη το NORIKS Slim – εσώρουχο σμίλευσης που λειαίνει τη γραμμή και μένει στη θέση του.<?php elseif ( function_exists('noriks_is_type') && noriks_is_type('tradesman') ): ?>Χιλιάδες εργάτες δουλεύουν ήδη με τις κάλτσες NORIKS Tradesman – μαλακό μαξιλάρωμα, ενισχυμένη φτέρνα και ταινία καμάρας.<?php elseif ( function_exists('noriks_is_type') && noriks_is_type('slabproof') ): ?>Χιλιάδες μάστορες δουλεύουν ήδη με κάλτσες NORIKS SlabProof – ζωνικό μαξιλάρωμα εκεί που το βήμα χτυπά πιο δυνατά, ενισχυμένη φτέρνα και δάχτυλα και στεγνά πόδια όλη τη βάρδια.<?php elseif ( function_exists('noriks_is_type') && noriks_is_type('fisiorest') ): ?>Χιλιάδες άνθρωποι χρησιμοποιούν ήδη το NORIKS NeckRelax για λιγότερο πόνο και ένταση στον αυχένα – έλξη, δόνηση και θερμότητα σε μία συσκευή.<?php elseif ( function_exists('noriks_is_type') && noriks_is_type('bunion') ): ?>Χιλιάδες άνθρωποι φοράνε ήδη τον διορθωτή NORIKS για λιγότερο πόνο και πιο ίσια θέση του δακτύλου – στο σπίτι, μπροστά στην τηλεόραση ή στον ύπνο.<?php elseif ( function_exists('noriks_is_type') && noriks_is_type('ortopas') ): ?>Χιλιάδες άνθρωποι φοράνε ήδη τη ζώνη NORIKS για λιγότερο πόνο και πιο σταθερή μέση – στη δουλειά, στο σήκωμα βάρους και στο πολύωρο κάθισμα.<?php elseif ( function_exists('noriks_is_type') && noriks_is_type('kompresijske-nogavice') ): ?>Χιλιάδες άντρες φοράνε ήδη τις κάλτσες συμπίεσης NORIKS για πιο ελαφριά και ξεκούραστα πόδια – στη δουλειά, στα ταξίδια και στην προπόνηση.<?php elseif ( function_exists('noriks_is_type') && noriks_is_type('bokserice') ): ?>Χιλιάδες άντρες φοράνε ήδη τα μπόξερ NORIKS – άνεση που κρατάει όλη μέρα.<?php elseif ( function_exists('noriks_is_type') && noriks_is_type('norikshers') ): ?>Χιλιάδες γυναίκες χρησιμοποιούν ήδη τις λωρίδες κολλαγόνου σιλικόνης HERS για πιο λείο, πιο σφριγηλό και πιο νεανικό δέρμα.<?php elseif ( function_exists('noriks_is_type') && noriks_is_type('leakboxers') ): ?>Χιλιάδες άνδρες φορούν ήδη τα απορροφητικά μποξεράκια NORIKS για στεγνή αίσθηση και αυτοπεποίθηση – χωρίς σερβιέτες και πάνες.<?php elseif ( function_exists('noriks_is_type') && noriks_is_type('kompresijske-majice') ): ?>Χιλιάδες άνδρες φορούν ήδη το φανελάκι συμπίεσης NORIKS για επίπεδη κοιλιά, καλύτερη στάση και περισσότερη αυτοπεποίθηση.<?php elseif ( function_exists('noriks_is_type') && noriks_is_type('ortopedski-jastuk') ): ?>Χιλιάδες πελάτες χρησιμοποιούν ήδη το ορθοπεδικό μαξιλάρι NORIKS ErgoSit για κάθισμα χωρίς πόνο σε κόκκυγα, μέση και γοφούς – στο αυτοκίνητο, στο γραφείο και στο σπίτι.<?php elseif ( function_exists('noriks_is_type') && noriks_is_type('kidsnest') ): ?>Χιλιάδες γονείς έχουν ήδη αντικαταστήσει το απλό μαξιλάρι με το NORIKS KidsNest – πιο ήσυχες νύχτες, αναπνοή από τη μύτη και ύπνος που πραγματικά ξεκουράζει.<?php elseif ( function_exists('noriks_is_type') && noriks_is_type('winecooler') ): ?>Χιλιάδες άνθρωποι κρατούν ήδη το κρασί τους δροσερό με το NORIKS WineCooler – ράβδο από ανοξείδωτο ατσάλι με στόμιο σερβιρίσματος, χωρίς σαμπανιέρα με πάγο και χωρίς νερωμένο κρασί.<?php else: ?><?php echo get_field("singlepp_content_standard_reviews_t3","options"); ?><?php endif; ?></p>
    </div>
  </section>
  </div>


  <style>
      @media (max-width: 768px) {

          .basic-reviews-section  {
               padding-left: 0px;
               padding-right: 0px;
            }
            .review .content {
                font-size: 13px;
            }
            .review .info {
                font-size: 13px;
                line-height: 1.3;
            }
            .review {

                padding-bottom: 15px;
                margin-bottom: 16px;

            }
      }
  </style>


  <style>
.loader {
  border: 4px solid #f3f3f3;
  border-top: 4px solid #f5a623;
  border-radius: 50%;
  width: 30px;
  height: 30px;
  animation: spin 0.8s linear infinite;
  margin: 0 auto;
}

@keyframes spin {
  0% { transform: rotate(0deg); }
  100% { transform: rotate(360deg); }
}

.extra-review-group {
  opacity: 0;
  transition: opacity 0.5s ease;
}

.extra-review-group.show {
  opacity: 1;
}
</style>







<?php
  // ===== CONFIG: LANGUAGE & DATA =====
  $reviews_language = get_field("webshop_language", "options");
  if (!$reviews_language) { $reviews_language = "EN"; }

  // Detect if current product belongs to bokserice group
  $current_product_id = (function_exists('is_product') && is_product()) ? get_queried_object_id() : get_the_id();
  $is_bokserice_page = ( function_exists('noriks_is_type') && noriks_is_type('bokserice') );
  $is_ortopas_page    = ( function_exists('noriks_is_type') && noriks_is_type('ortopas', $current_product_id) );
  $is_bunion_page     = ( function_exists('noriks_is_type') && noriks_is_type('bunion', $current_product_id) );
  $is_fisiorest_page  = ( function_exists('noriks_is_type') && noriks_is_type('fisiorest', $current_product_id) );
  $is_norikshers_page = ( function_exists('noriks_is_type') && noriks_is_type('norikshers', $current_product_id) );
  $is_leakboxers_page = ( function_exists('noriks_is_type') && noriks_is_type('leakboxers', $current_product_id) );
  $is_kompmajice_page = ( function_exists('noriks_is_type') && noriks_is_type('kompresijske-majice', $current_product_id) );
  $is_jastuk_page     = ( function_exists('noriks_is_type') && noriks_is_type('ortopedski-jastuk', $current_product_id) );
  $is_kidsnest_page   = ( function_exists('noriks_is_type') && noriks_is_type('kidsnest', $current_product_id) );
  $is_kneefix_page    = ( function_exists('noriks_is_type') && noriks_is_type('kneefix', $current_product_id) );

  // Fallback product name shown in review cards.
  $rv_fallback_title = ( function_exists('noriks_is_type') && noriks_is_type('kompresijske-nogavice') ) ? 'Κάλτσες συμπίεσης NORIKS'
                     : ( $is_ortopas_page ? 'Ζώνη μέσης NORIKS'
                     : ( $is_bunion_page ? 'Διορθωτής κότσι NORIKS'
                     : ( $is_fisiorest_page ? 'NORIKS NeckRelax'
                     : ( $is_kneefix_page ? 'Νάρθηκας γόνατος NORIKS KneeFix'
                     : ( $is_kidsnest_page ? 'NORIKS KidsNest μαξιλάρι'
                     : ( $is_jastuk_page ? 'NORIKS ErgoSit ορθοπεδικό μαξιλάρι'
                     : ( $is_leakboxers_page ? 'NORIKS απορροφητικά μποξεράκια'
                     : ( $is_kompmajice_page ? 'NORIKS FIT φανελάκι συμπίεσης'
                     : ( $is_norikshers_page ? 'NORIKS HERS' : 'Ένα γκρι μπλουζάκι' ) ) ) ) ) ) ) ) );
  if ( function_exists('noriks_is_type') && noriks_is_type('controlpro') ) { $rv_fallback_title = 'NORIKS ControlPro συσκευή πυελικού εδάφους'; }
  if ( function_exists('noriks_is_type') && noriks_is_type('hyd') ) { $rv_fallback_title = 'NORIKS HYD'; }
  if ( function_exists('noriks_is_type') && noriks_is_type('cloud') ) { $rv_fallback_title = 'NORIKS Cloud'; }
  if ( function_exists('noriks_is_type') && noriks_is_type('cloath') ) { $rv_fallback_title = 'NORIKS DuoDry'; }
  if ( function_exists('noriks_is_type') && noriks_is_type('snug') ) { $rv_fallback_title = 'NORIKS Snug μαξιλάρι σώματος'; }
  if ( function_exists('noriks_is_type') && noriks_is_type('kompwom') ) { $rv_fallback_title = 'NORIKS FIT Woman μπλούζα σμίλευσης'; }
  if ( function_exists('noriks_is_type') && noriks_is_type('pal') ) { $rv_fallback_title = 'NORIKS Pal μπαστούνι βάδισης'; }
  if ( function_exists('noriks_is_type') && noriks_is_type('bowl') ) { $rv_fallback_title = 'NORIKS Bowl ορθοπεδικό μπολ σκύλου'; }
  if ( function_exists('noriks_is_type') && noriks_is_type('mamabelt') ) { $rv_fallback_title = 'NORIKS MamaBelt | Ζώνη ασφαλείας για εγκύους στο αυτοκίνητο'; }
  if ( function_exists('noriks_is_type') && noriks_is_type('winecooler') ) { $rv_fallback_title = 'NORIKS WineCooler ψύκτης κρασιού'; }
  if ( function_exists('noriks_is_type') && noriks_is_type('red') ) { $rv_fallback_title = 'NORIKS RedRelief θεραπεία με κόκκινο φως'; }
  if ( function_exists('noriks_is_type') && noriks_is_type('kneeheat') ) { $rv_fallback_title = 'NORIKS KneeHeat συσκευή θέρμανσης και μασάζ γονάτου'; }
  if ( function_exists('noriks_is_type') && noriks_is_type('slabproof') ) { $rv_fallback_title = 'NORIKS SlabProof™ Κάλτσες Εργασίας'; }
  if ( function_exists('noriks_is_type') && noriks_is_type('tradesman') ) { $rv_fallback_title = 'Κάλτσες εργασίας NORIKS Tradesman'; }
  if ( function_exists('noriks_is_type') && noriks_is_type('shiftclog') ) { $rv_fallback_title = 'NORIKS ShiftClog | Σαμπό εργασίας με μαλακή σόλα'; }
  if ( function_exists('noriks_is_type') && noriks_is_type('shapeshorts') ) { $rv_fallback_title = 'NORIKS ShapeShorts | Ανδρικό σορτς συμπίεσης με ψηλή μέση'; }
  if ( function_exists('noriks_is_type') && noriks_is_type('tank') ) { $rv_fallback_title = 'NORIKS Comfort | Τοπ με ενσωματωμένο σουτιέν'; }
  if ( function_exists('noriks_is_type') && noriks_is_type('utilitypants') ) { $rv_fallback_title = 'NORIKS UtilityPants | Ελαστικό αδιάβροχο παντελόνι εργασίας με 10 τσέπες'; }
  if ( function_exists('noriks_is_type') && noriks_is_type('puretitan') ) { $rv_fallback_title = 'NORIKS PureTitan | Τηγάνι από 100% καθαρό τιτάνιο'; }
  if ( function_exists('noriks_is_type') && noriks_is_type('gordura') ) { $rv_fallback_title = 'NORIKS ShapeBody | Κορμάκι διαμόρφωσης σιλουέτας'; }
  if ( function_exists('noriks_is_type') && noriks_is_type('leash') ) { $rv_fallback_title = 'NORIKS Leash | Επεκτεινόμενο λουράκι ασφαλείας κινητού με ατσάλινο καλώδιο'; }
  if ( function_exists('noriks_is_type') && noriks_is_type('kneesleeve') ) { $rv_fallback_title = 'NORIKS KneeSleeve | Επιγονατίδες συμπίεσης για γόνατα και πόδια (ζευγάρι)'; }
  if ( function_exists('noriks_is_type') && noriks_is_type('grandpa') ) { $rv_fallback_title = 'NORIKS Grandpa | μπαλακλάβα σκι με ρεαλιστικό πρόσωπο'; }
  if ( function_exists('noriks_is_type') && noriks_is_type('straw') ) { $rv_fallback_title = 'NORIKS AquaStraw | Καλαμάκι-φίλτρο νερού έκτακτης ανάγκης με σετ φιλτραρίσματος'; }
  if ( function_exists('noriks_is_type') && noriks_is_type('slim') ) { $rv_fallback_title = 'NORIKS Slim σλιπ σμίλευσης'; }

  // Include review pools (own pool per orto product group)
  if ( function_exists('noriks_is_type') && noriks_is_type('snug') ) {
    include get_stylesheet_directory() . '/auto_reviews/GR_snug.php';
  } elseif ( function_exists('noriks_is_type') && noriks_is_type('kompwom') ) {
    include get_stylesheet_directory() . '/auto_reviews/GR_kompwom.php';
  } elseif ( function_exists('noriks_is_type') && noriks_is_type('bowl') ) {
    include get_stylesheet_directory() . '/auto_reviews/GR_bowl.php';
  } elseif ( function_exists('noriks_is_type') && noriks_is_type('mamabelt') ) {
    include get_stylesheet_directory() . '/auto_reviews/GR_mamabelt.php';
  } elseif ( function_exists('noriks_is_type') && noriks_is_type('winecooler') ) {
    include get_stylesheet_directory() . '/auto_reviews/GR_winecooler.php';
  } elseif ( function_exists('noriks_is_type') && noriks_is_type('pal') ) {
    include get_stylesheet_directory() . '/auto_reviews/GR_pal.php';
  } elseif ( function_exists('noriks_is_type') && noriks_is_type('red') ) {
    include get_stylesheet_directory() . '/auto_reviews/GR_red.php';
  } elseif ( function_exists('noriks_is_type') && noriks_is_type('kneeheat') ) {
    include get_stylesheet_directory() . '/auto_reviews/GR_kneeheat.php';
  } elseif ( function_exists('noriks_is_type') && noriks_is_type('slabproof') ) {
    include get_stylesheet_directory() . '/auto_reviews/GR_slabproof.php';
} elseif ( function_exists('noriks_is_type') && noriks_is_type('tradesman') ) {
    include get_stylesheet_directory() . '/auto_reviews/GR_tradesman.php';
} elseif ( function_exists('noriks_is_type') && noriks_is_type('shiftclog') ) {
    include get_stylesheet_directory() . '/auto_reviews/GR_shiftclog.php';
} elseif ( function_exists('noriks_is_type') && noriks_is_type('shapeshorts') ) {
    include get_stylesheet_directory() . '/auto_reviews/GR_shapeshorts.php';
} elseif ( function_exists('noriks_is_type') && noriks_is_type('tank') ) {
    include get_stylesheet_directory() . '/auto_reviews/GR_tank.php';
} elseif ( function_exists('noriks_is_type') && noriks_is_type('utilitypants') ) {
    include get_stylesheet_directory() . '/auto_reviews/GR_utilitypants.php';
} elseif ( function_exists('noriks_is_type') && noriks_is_type('puretitan') ) {
    include get_stylesheet_directory() . '/auto_reviews/GR_puretitan.php';
} elseif ( function_exists('noriks_is_type') && noriks_is_type('gordura') ) {
    include get_stylesheet_directory() . '/auto_reviews/GR_gordura.php';
} elseif ( function_exists('noriks_is_type') && noriks_is_type('leash') ) {
    include get_stylesheet_directory() . '/auto_reviews/GR_leash.php';
} elseif ( function_exists('noriks_is_type') && noriks_is_type('kneesleeve') ) {
    include get_stylesheet_directory() . '/auto_reviews/GR_kneesleeve.php';
} elseif ( function_exists('noriks_is_type') && noriks_is_type('grandpa') ) {
    include get_stylesheet_directory() . '/auto_reviews/GR_grandpa.php';
} elseif ( function_exists('noriks_is_type') && noriks_is_type('straw') ) {
    include get_stylesheet_directory() . '/auto_reviews/GR_straw.php';
} elseif ( function_exists('noriks_is_type') && noriks_is_type('slim') ) {
  include get_stylesheet_directory() . '/auto_reviews/GR_slim.php';
  } else
  if ( function_exists('noriks_is_type') && noriks_is_type('cloath') ) {
    include get_stylesheet_directory() . '/auto_reviews/GR_cloath.php';
  } else  if ( function_exists('noriks_is_type') && noriks_is_type('cloud') ) {
    include get_stylesheet_directory() . '/auto_reviews/GR_cloud.php';
  } else  if ( function_exists('noriks_is_type') && noriks_is_type('hyd') ) {
    include get_stylesheet_directory() . '/auto_reviews/GR_hyd.php';
  } elseif ( function_exists('noriks_is_type') && noriks_is_type('controlpro') ) {
    include get_stylesheet_directory() . '/auto_reviews/GR_controlpro.php';
  } elseif ( $is_kneefix_page ) {
    include get_stylesheet_directory() . '/auto_reviews/GR_kneefix.php';
  } elseif ( $is_kidsnest_page ) {
    include get_stylesheet_directory() . '/auto_reviews/GR_kidsnest.php';
  } elseif ( $is_jastuk_page ) {
    include get_stylesheet_directory() . '/auto_reviews/GR_ortopedski_jastuk.php';
  } elseif ( $is_leakboxers_page ) {
    include get_stylesheet_directory() . '/auto_reviews/GR_leakboxers.php';
  } elseif ( $is_kompmajice_page ) {
    include get_stylesheet_directory() . '/auto_reviews/GR_kompresijske-majice.php';
  } elseif ( $is_norikshers_page ) {
    include get_stylesheet_directory() . '/auto_reviews/GR_norikshers.php';
  } elseif ( $is_fisiorest_page ) {
    include get_stylesheet_directory() . '/auto_reviews/GR_fisiorest.php';
  } elseif ( $is_bunion_page ) {
    include get_stylesheet_directory() . '/auto_reviews/GR_bunion.php';
  } elseif ( $is_ortopas_page ) {
    include get_stylesheet_directory() . '/auto_reviews/GR_ortopas.php';
  } elseif ( ( function_exists('noriks_is_type') && noriks_is_type('kompresijske-nogavice') ) ) {
      include get_stylesheet_directory() . '/auto_reviews/GR_nogavice.php';
  } elseif ( ! $is_bokserice_page )  {
    include get_stylesheet_directory() . '/auto_reviews/'.$reviews_language.'.php';
  } else {
    include get_stylesheet_directory() . '/auto_reviews/'.$reviews_language.'_bokserice.php';
  }

  include get_stylesheet_directory() . '/auto_reviews/'.$reviews_language.'-2.php';

  // Ensure arrays exist
  $auto_reviews_en   = is_array($auto_reviews_en)   ? $auto_reviews_en   : [];
  $auto_reviews_ship = isset($auto_reviews_ship) && is_array($auto_reviews_ship) ? $auto_reviews_ship : [];

  // ===== HELPERS: STABLE DAILY RANDOMIZATION =====

  /**
   * Get WP/Woo timezone (fallback Europe/Ljubljana).
   */
  function reviews_wp_tz(): DateTimeZone {
    $tz_string = function_exists('wp_timezone_string') ? wp_timezone_string() : (get_option('timezone_string') ?: 'Europe/Ljubljana');
    return new DateTimeZone($tz_string ?: 'Europe/Ljubljana');
  }

  /**
   * Deterministic "random" integer in [0, $mod-1] from a seed string.
   */
  function stable_mod_index(string $seed, int $mod): int {
    if ($mod <= 0) return 0;
    $h = substr(sha1($seed), 0, 8); // 32-bit slice
    $n = hexdec($h);
    return (int) ($n % $mod);
  }

  /**
   * Deterministic shuffle based on a seed string. (Stable for a given seed.)
   */
  function shuffle_with_seed(array $arr, string $seed): array {
    if (empty($arr)) return $arr;
    $keys = array_keys($arr);
    usort($keys, function($a, $b) use ($seed) {
      $ha = sha1($seed . ':' . $a);
      $hb = sha1($seed . ':' . $b);
      return strcmp($ha, $hb);
    });
    $out = [];
    foreach ($keys as $k) { $out[] = $arr[$k]; }
    return $out;
  }

  /**
   * Build/caches a pool of products: [['title'=>..., 'url'=>...], ...]
   */
  function get_wc_product_pool(
      $transient_key = 'reviews_product_pool_cache_v4',
      $ttl = 12 * HOUR_IN_SECONDS
  ) {
      if ( ! function_exists( 'wc_get_products' ) ) {
          return [];
      }

      $product_id = 0;
      if ( function_exists( 'is_product' ) && is_product() ) {
          $product_id = get_queried_object_id();
      }

      $is_bokserice  = false;
      $is_norikshers = false;
      $is_jastuk     = false;
      $is_fisiorest = false;
      $is_bunion = false;
      $is_ortopas = false;
      $is_nogavice = false;
      $is_kidsnest   = false;
      if ( $product_id ) {
          $is_bokserice = ( function_exists('noriks_is_type') && noriks_is_type('bokserice', $product_id) );
          $is_norikshers = ( function_exists('noriks_is_type') && noriks_is_type('norikshers', $product_id) );
          $is_jastuk     = ( function_exists('noriks_is_type') && noriks_is_type('ortopedski-jastuk', $product_id) );
          $is_fisiorest = ( function_exists('noriks_is_type') && noriks_is_type('fisiorest', $product_id) );
          $is_bunion = ( function_exists('noriks_is_type') && noriks_is_type('bunion', $product_id) );
          $is_ortopas = ( function_exists('noriks_is_type') && noriks_is_type('ortopas', $product_id) );
          $is_nogavice = ( function_exists('noriks_is_type') && noriks_is_type('kompresijske-nogavice', $product_id) );
          $is_kidsnest   = ( function_exists('noriks_is_type') && noriks_is_type('kidsnest', $product_id) );
      }

      /* Kljuc se izpelje iz tipa izdelka — rocni seznam zastavic je zaostajal
         za vejami in je npr. KneeFixu stregel predpomnjeni bazen majic. */
      $noriks_key_type = 'all';
      if ( function_exists( 'noriks_is_type' ) ) {
          foreach ( array( 'kneefix', 'kidsnest', 'ortopedski-jastuk', 'leakboxers', 'kompresijske-majice', 'norikshers', 'fisiorest', 'bunion', 'ortopas', 'kompresijske-nogavice', 'nosilka', 'controlpro', 'dental', 'hairmagic', 'norikshersbrush', 'noriks-cards', 'cloath', 'bra', 'hyd', 'snore', 'cloud', 'bokserice' ) as $t ) {
              if ( noriks_is_type( $t, $product_id ) ) { $noriks_key_type = $t; break; }
          }
      }
      $cache_key = $transient_key . '_' . $noriks_key_type;

      if ( function_exists( 'get_transient' ) ) {
          $cached = get_transient( $cache_key );
          if ( ! empty( $cached ) && is_array( $cached ) ) {
              return $cached;
          }
      }

      $args = [
          'status'  => 'publish',
          'limit'   => -1,
          'return'  => 'ids',
          'orderby' => 'date',
          'order'   => 'DESC',
      ];

      if ( $is_kidsnest ) {
          $args['category'] = [ 'orto-kidsnest' ];
      } elseif ( $is_jastuk ) {
          $args['category'] = [ 'orto-ortopedski-jastuk' ];
      } elseif ( $is_norikshers ) {
          $args['category'] = [ 'orto-norikshers', 'orto-noriks-hers' ];
      } elseif ( $is_bokserice ) {
          $args['category'] = [ 'mpoxer' ];
      } elseif ( $is_fisiorest ) {
        $args['category'] = [ 'orto-fisiorest', 'fisiorest' ];
    } elseif ( $is_bunion ) {
        $args['category'] = [ 'orto-bunion', 'bunion' ];
    } elseif ( $is_ortopas ) {
        $args['category'] = [ 'orto-ortopas', 'ortopas' ];
    } elseif ( $is_nogavice ) {
        $args['category'] = [ 'orto-kompresijske-carape', 'kaltses', 'socks', 'ponozky' ];
    } elseif ( function_exists('noriks_is_type') && noriks_is_type('kneefix', $product_id) ) {
        $args['category'] = [ 'orto-kneefix' ];
      } elseif ( function_exists('noriks_is_type') && noriks_is_type('controlpro', $product_id) ) {
        $args['category'] = [ 'orto-controlpro' ];
    } elseif ( function_exists('noriks_is_type') && noriks_is_type('leakboxers', $product_id) ) {
        $args['category'] = [ 'orto-leak-boxers', 'leak-boxers' ];
    } elseif ( function_exists('noriks_is_type') && noriks_is_type('kompresijske-majice', $product_id) ) {
        $args['category'] = [ 'orto-kompresijske-majice', 'kompresijske-majice' ];
    } else {
          // Stranice majica: bazen SAMO iz kategorije majica (s podkategorijama).
          // Prije je uzimao sve osim bokserica, pa su recenzije o majicama
          // zavrsavale pod orto proizvodima (Cloth XXL, Cool Curl…).
          $args['category'] = [ 'mplouzoakia' ];
      }

      $ids = wc_get_products( $args );

      $pool = [];
      if ( ! empty( $ids ) ) {
          foreach ( $ids as $pid ) {
              $title = get_the_title( $pid );
              $url   = get_permalink( $pid );
              if ( $title && $url ) {
                  $pool[] = [
                      'title' => $title,
                      'url'   => $url,
                  ];
              }
          }
      }

      if ( function_exists( 'set_transient' ) ) {
          set_transient( $cache_key, $pool, $ttl );
      }

      return $pool;
  }

  /**
   * Load avatar images from theme folder and return URLs.
   * Expected folders:
   *  - /auto_reviews/bokserice-slike/
   *  - /auto_reviews/majice-slike/
   */
  function get_review_avatar_pool(string $type = 'majice'): array {
    $type = ($type === 'bokserice') ? 'bokserice' : 'majice';

    $dir_path = trailingslashit(get_stylesheet_directory()) . 'auto_reviews/' . $type . '-slike/';
    $dir_url  = trailingslashit(get_stylesheet_directory_uri()) . 'auto_reviews/' . $type . '-slike/';

    if ( ! is_dir($dir_path) ) return [];

    $files = glob($dir_path . '*.{jpg,jpeg,png,webp,JPG,JPEG,PNG,WEBP}', GLOB_BRACE);
    if (empty($files)) return [];

    $urls = [];
    foreach ($files as $f) {
      $base = basename($f);
      if ($base && $base[0] !== '.') {
        $urls[] = $dir_url . rawurlencode($base);
      }
    }
    return $urls;
  }

  /**
   * Assign avatars (some real, some placeholder) deterministically per day + review index.
   * If real image is chosen, sets $r['avatar_url'].
   */
  function assign_avatars_stable(array $reviews, array $avatar_pool, string $daily_seed, string $context_seed = 'product', int $real_probability_percent = 60): array {
    $count = count($avatar_pool);
    foreach ($reviews as $i => &$r) {
      $r['avatar_url'] = '';

      if ($count <= 0) continue;

      $roll = stable_mod_index($daily_seed . ':avatar-roll:' . $context_seed . ':' . $i, 100);
      if ($roll < max(0, min(100, $real_probability_percent))) {
        $pick_i = stable_mod_index($daily_seed . ':avatar-pick:' . $context_seed . ':' . $i, $count);
        $r['avatar_url'] = $avatar_pool[$pick_i] ?? '';
      }
    }
    return $reviews;
  }



  /**
 * Avatar images rules:
 * - First $first_n reviews ALWAYS get an image (if available)
 * - Remaining images (unique) are placed randomly within reviews [$range_start .. $range_end]
 * - Each image can appear ONLY once
 * - Deterministic per day (stable daily seed)
 */
function assign_unique_avatars_first3_then_random_until30(
  array $reviews,
  array $avatar_pool,
  string $daily_seed,
  string $context_seed = 'product',
  int $first_n = 3,
  int $range_start = 3,   // 0-based index: review #4
  int $range_end = 30     // 1-based count: up to review #30 -> last index 29
): array {
  $total = count($reviews);
  if ($total <= 0) return $reviews;

  // Ensure key exists and default is placeholder
  foreach ($reviews as &$r) { $r['avatar_url'] = ''; }
  unset($r);

  if (empty($avatar_pool)) return $reviews;

  // Deterministic shuffle of images (stable per day)
  $pool = shuffle_with_seed($avatar_pool, 'avatar-pool:' . $daily_seed . ':' . $context_seed);
  $pool_count = count($pool);

  // 1) First N reviews always get images (as many as available)
  $first_n = max(0, min($first_n, $total, $pool_count));
  for ($i = 0; $i < $first_n; $i++) {
    $reviews[$i]['avatar_url'] = $pool[$i] ?? '';
  }

  // If no more images left, finish
  if ($pool_count <= $first_n) return $reviews;

  // 2) Randomly place remaining images from review #4 to #30 (indexes 3..29)
  $last_index = min($total - 1, $range_end - 1);
  if ($last_index < $range_start) return $reviews;

  $eligible = range($range_start, $last_index);

  // Deterministic shuffle of eligible positions (stable per day)
  $eligible = shuffle_with_seed($eligible, 'avatar-positions:' . $daily_seed . ':' . $context_seed);

  $remaining_images = array_slice($pool, $first_n);
  $take = min(count($remaining_images), count($eligible));

  for ($j = 0; $j < $take; $j++) {
    $pos = $eligible[$j];
    $reviews[$pos]['avatar_url'] = $remaining_images[$j] ?? '';
  }

  return $reviews;
}



  /**
 * Assign avatars for first N reviews:
 * - Use each real image at most once (no repeats).
 * - Only apply to first $use_first_n reviews.
 * - After that (or if pool runs out), use placeholder (avatar_url = '').
 * Deterministic per day.
 */
function assign_unique_avatars_first_n(array $reviews, array $avatar_pool, string $daily_seed, string $context_seed = 'product', int $use_first_n = 10): array {
  $total = count($reviews);
  if ($total <= 0) return $reviews;

  // Ensure every review has the key
  foreach ($reviews as &$r) { $r['avatar_url'] = ''; }
  unset($r);

  if (empty($avatar_pool)) return $reviews;

  // Deterministic shuffled image order for the day + context
  $shuffled_pool = shuffle_with_seed($avatar_pool, 'avatar-pool:' . $daily_seed . ':' . $context_seed);

  // We can only place as many images as we have, and only in first N reviews
  $limit = min($use_first_n, $total, count($shuffled_pool));

  for ($i = 0; $i < $limit; $i++) {
    $reviews[$i]['avatar_url'] = $shuffled_pool[$i] ?? '';
  }

  return $reviews;
}

  /**
   * Assign a deterministic product (title+url) to each review for the day.
   * Stable per day AND per review index.
   */
  function assign_products_stable(array $reviews, array $product_pool, string $daily_seed): array {
    $count = count($product_pool);
    foreach ($reviews as $i => &$r) {
      if ($count > 0) {
        $pick = $product_pool[ stable_mod_index($daily_seed . ':prod:' . $i, $count) ];
        $r['product_title'] = $pick['title'];
        $r['product_url']   = $pick['url'];
      } else {
        $r['product_title'] = $r['product_title'] ?? '';
        $r['product_url']   = $r['product_url']   ?? '';
      }
    }
    return $reviews;
  }

  /**
   * Distribute review dates backward from today to a cutoff date (inclusive),
   * with a deterministic per-day count using the daily seed.
   */
  function assign_dates_stable(array $reviews, string $cutoff_date_string = '20.6.2025', int $min_per_day = 2, int $max_per_day = 9, string $display_format = 'j.n.Y'): array {
    if (empty($reviews)) return $reviews;

    $tz      = reviews_wp_tz();
    $today   = new DateTime('today', $tz);
     $today->modify('-7 days'); // newest review date = today - 7 days
    $cutoff  = DateTime::createFromFormat('j.n.Y', $cutoff_date_string, $tz) ?: new DateTime('20.6.2025', $tz);
    if ($cutoff > $today) $cutoff = clone $today;

    $daily_seed = $today->format('Y-m-d');
    $reviews    = shuffle_with_seed($reviews, 'reviews-order:' . $daily_seed);

    $total    = count($reviews);
    $assigned = 0;
    $day_off  = 0;

    while ($assigned < $total) {
      $date = (clone $today)->modify("-{$day_off} days");
      if ($date < $cutoff) $date = clone $cutoff;

      $span   = max(0, $max_per_day - $min_per_day);
      $add    = ($span > 0) ? (stable_mod_index('perday:'.$daily_seed.':'.$day_off, $span + 1)) : 0;
      $perday = $min_per_day + $add;

      $take = min($perday, $total - $assigned);
      for ($i = 0; $i < $take; $i++) {
        $reviews[$assigned]['assigned_date'] = $date->format($display_format);
        $assigned++;
      }

      $day_off++;
      if ($date == $cutoff && $assigned >= $total) break;
    }

    foreach ($reviews as &$r) {
      if (empty($r['assigned_date'])) $r['assigned_date'] = $cutoff->format($display_format);
    }
    return $reviews;
  }

  // ===== BUILD FOR TODAY =====
  $tz         = reviews_wp_tz();
  $today_obj  = new DateTime('today', $tz);
  $daily_seed = $today_obj->format('Y-m-d');

  // Avatar pools based on page category
  $avatar_type = $is_bokserice_page ? 'bokserice' : 'majice';
  // Belt + bunion + fisiorest + norikshers + leak boxers + kompresijske majice + ortopedski jastuk + kidsnest: text-only reviews (no avatar images).
  $noriks_no_photos = function_exists('noriks_is_type') && (
        noriks_is_type('kompresijske-nogavice') ||
        noriks_is_type('ortopas') ||
        noriks_is_type('bunion') ||
        noriks_is_type('fisiorest') ||
        noriks_is_type('kneefix') ||
        noriks_is_type('kidsnest') ||
        noriks_is_type('ortopedski-jastuk') ||
        noriks_is_type('leakboxers') ||
        noriks_is_type('kompresijske-majice') ||
        noriks_is_type('norikshers') ||
        noriks_is_type('nosilka') ||
        noriks_is_type('controlpro') ||
        noriks_is_type('dental') ||
        noriks_is_type('hairmagic') ||
        noriks_is_type('norikshersbrush') ||
        noriks_is_type('noriks-cards') ||
        noriks_is_type('cloath') ||
        noriks_is_type('bra') ||
        noriks_is_type('hyd') ||
        noriks_is_type('snore') ||
        noriks_is_type('cloud') ||
        noriks_is_type('snug') ||
        noriks_is_type('kompwom') ||
        ( noriks_is_type('bowl') || noriks_is_type('winecooler') || noriks_is_type('mamabelt') ) ||
        noriks_is_type('pal') ||
        noriks_is_type('red') ||
        noriks_is_type('kneeheat') ||
        noriks_is_type('slabproof') ||
        noriks_is_type('tradesman') ||
        noriks_is_type('shiftclog') ||
        noriks_is_type('shapeshorts') ||
        noriks_is_type('tank') ||
        noriks_is_type('utilitypants') ||
        noriks_is_type('puretitan') ||
        noriks_is_type('gordura') ||
        noriks_is_type('leash') ||
        noriks_is_type('grandpa') ||
        noriks_is_type('straw') ||
        noriks_is_type('kneesleeve') ||
        noriks_is_type('slim')
  );
  // fotografije osoba: samo na odjeci (majice, bokserice, kompleti), ne na ortopedskim pomagalima
  // MAJICE i BOKSERICE: recenzije BEZ fotografija - isti uvjet kao nove why sekcije.
  $noriks_no_photos = $noriks_no_photos
    || has_term( array( 'orto-majice', 'mplouzoakia', 't-shirts', 'mplouzoakia-mavro', 'orto-majica-darila' ), 'product_cat', get_the_ID() )
    || has_term( array( 'sady', 'set', 'seta', 'bundles' ), 'product_cat', get_the_ID() )
    || has_term( array( 'orto-starter2', 'orto-bokserice', 'mpoxerakia', 'boxers', 'mpoxer' ), 'product_cat', get_the_ID() );
  $avatar_pool = $noriks_no_photos ? array() : get_review_avatar_pool($avatar_type);

  // On single-product landing pages (leak boxers / kompresijske majice) the cards should
  // reference THIS product (via $rv_fallback_title), not random pool products.
    // Izdelki z lastnim imenom v karticah mnenj ne smejo dobiti nakljucnega izdelka iz kataloga.
  $rv_own_name = ( function_exists('noriks_is_type') && (
      noriks_is_type('cloud') || noriks_is_type('cloath') || noriks_is_type('hyd') || noriks_is_type('snug')
   || noriks_is_type('kompwom') || ( noriks_is_type('bowl') || noriks_is_type('winecooler') || noriks_is_type('mamabelt') ) || noriks_is_type('pal') || noriks_is_type('red') || noriks_is_type('kneeheat') || noriks_is_type('slabproof') || noriks_is_type('tradesman') || noriks_is_type('shiftclog') || noriks_is_type('shapeshorts') || noriks_is_type('tank') || noriks_is_type('utilitypants') || noriks_is_type('puretitan') || noriks_is_type('gordura') || noriks_is_type('leash') || noriks_is_type('kneesleeve') || noriks_is_type('grandpa') || noriks_is_type('straw') || noriks_is_type('slim')
   || noriks_is_type('controlpro') || noriks_is_type('kidsnest') || noriks_is_type('ortopedski-jastuk')
   || noriks_is_type('bunion') || noriks_is_type('fisiorest') || noriks_is_type('ortopas')
   || noriks_is_type('norikshers') || noriks_is_type('kompresijske-nogavice') ) );
  $product_pool = ( $is_leakboxers_page || $is_kompmajice_page || $is_kneefix_page || $rv_own_name ) ? array() : get_wc_product_pool();

  // 1) Stable daily shuffle of review pools
  $auto_reviews_en   = shuffle_with_seed($auto_reviews_en,   'pool-en:'   . $daily_seed);
  $auto_reviews_ship = shuffle_with_seed($auto_reviews_ship, 'pool-ship:' . $daily_seed);

  // 2) Stable product assignment for the day
  $auto_reviews_en   = assign_products_stable($auto_reviews_en,   $product_pool, $daily_seed);
  $auto_reviews_ship = assign_products_stable($auto_reviews_ship, $product_pool, $daily_seed);

  // 3) Deterministic date distribution back to cutoff 20.06.2025
  $auto_reviews_en   = assign_dates_stable($auto_reviews_en,   '20.6.2025', 2, 9, 'j.n.Y');
  $auto_reviews_ship = assign_dates_stable($auto_reviews_ship, '20.6.2025', 2, 9, 'j.n.Y');


  // 4) Deterministic avatars (some real, some placeholder)
$auto_reviews_en   = assign_unique_avatars_first3_then_random_until30($auto_reviews_en,   $avatar_pool, $daily_seed, 'product', 3, 3, 30);

$auto_reviews_ship = assign_unique_avatars_first_n($auto_reviews_ship, $avatar_pool, $daily_seed, 'shipping', 0);




  // ===== PAGINATION CHUNKS =====
  $initial_count = 18;   // show on load
  $load_count    = 9;    // per "load more"

  $initial_product   = array_slice($auto_reviews_en, 0, $initial_count);
  $remaining_product = array_slice($auto_reviews_en, $initial_count);
  $chunks_product    = array_chunk($remaining_product, $load_count);

  $initial_ship   = array_slice($auto_reviews_ship, 0, $initial_count);
  $remaining_ship = array_slice($auto_reviews_ship, $initial_count);
  $chunks_ship    = array_chunk($remaining_ship, $load_count);

  // Dynamic counts
  $prod_count = count($auto_reviews_en);
  $ship_count = count($auto_reviews_ship);
?>

<?php if ( $is_ortopas_page || $is_bunion_page || $is_fisiorest_page || $is_norikshers_page || $is_jastuk_page || $is_kidsnest_page || $is_kneefix_page ) : ?>
<style>/* belt + bunion + fisiorest + norikshers + jastuk + kidsnest: text-only reviews, no avatar */ #reviews-section .avatar { display: none !important; }</style>
<?php endif; ?>

<section id="reviews-section" class="basic-reviews-section" style="margin-bottom:40px!important;padding-bottom:40px!important;">
  <div class="container basic-reviews-section-container" style="width:100%;max-width:1440px;padding-top:20px!important;margin:0 auto;padding-left: 10px; padding-right: 10px;">

    <!-- Tabs -->
    <div class="reviews-tabs" style="display:flex;gap:18px;border-bottom:1px solid #cbc8c8;margin-bottom:18px;">
      <button type="button" class="reviews-tab is-active" data-tab="product"
        style="appearance:none;background:#00000008;border:1px solid #cbc8c8;border-bottom:0;padding:8px 14px;border-radius:0;font-weight:700;">
        <?php echo esc_html__('Κριτικές προϊόντος', 'your-textdomain'); ?> (692)
      </button>
      <button type="button" class="reviews-tab" data-tab="shipping"
        style="appearance:none;background:transparent;border:1px solid transparent;border-bottom:0;padding:8px 14px;border-radius:0;font-weight:700;">
        <?php echo esc_html__('Κριτικές παράδοσης', 'your-textdomain'); ?> (389)
      </button>
    </div>

    <!-- PRODUCT GRID (default visible) -->
    <div class="reviews-grid" id="reviews-grid-product">
      <?php if (!empty($initial_product)) : foreach ($initial_product as $review) :
        $name  = $review['name'] ?? 'Ανώνυμος';
        $text  = $review['text'] ?? '';
        $title = !empty($review['product_title']) ? $review['product_title'] : $rv_fallback_title;
        $url   = !empty($review['product_url'])   ? $review['product_url']   : '#';
        $stars = '★★★★★';
        $date_display = $review['assigned_date'] ?? '';
        $avatar_url   = !empty($review['avatar_url']) ? $review['avatar_url'] : '';
      ?>
        <article class="review-card">
          <div class="card-top">
            <h3 class="product-title"><a href="<?php echo esc_url($url); ?>">
              <?php echo esc_html($title); ?>
            </a></h3>
            <div class="date">
              <?php echo esc_html($date_display); ?>
            </div>
          </div>
          <div class="stars"><?php echo $stars; ?></div>
          <div class="identity">
            <?php if ($avatar_url) : ?>
              <div class="avatar"><img src="<?php echo esc_url($avatar_url); ?>" alt="" loading="lazy" /></div>
            <?php else : ?>
              <div class="avatar">👤</div>
            <?php endif; ?>
            <div class="name"><?php echo esc_html($name); ?></div>
            <span class="verified"><?php _e('Επιβεβαιωμένο','your-textdomain'); ?></span>
          </div>
          <div class="content"><?php echo esc_html($text); ?></div>
        </article>
      <?php endforeach; endif; ?>
    </div>

    <!-- SHIPPING GRID (hidden initially) -->
    <div class="reviews-grid" id="reviews-grid-shipping" style="display:none;">
      <?php if (!empty($initial_ship)) : foreach ($initial_ship as $review) :
        $name  = $review['name'] ?? 'Ανώνυμος';
        $text  = $review['text'] ?? '';
        $title = !empty($review['product_title']) ? $review['product_title'] : $rv_fallback_title;
        $url   = !empty($review['product_url'])   ? $review['product_url']   : '#';
        $stars = '★★★★★';
        $date_display = $review['assigned_date'] ?? '';
        $avatar_url   = !empty($review['avatar_url']) ? $review['avatar_url'] : '';
      ?>
        <article class="review-card">
          <div class="card-top">
            <h3 class="product-title">
              <a href="<?php echo esc_url($url); ?>">
                <?php echo esc_html($title); ?>
              </a>
            </h3>
            <div class="date">
              <?php echo esc_html($date_display); ?>
            </div>
          </div>
          <div class="stars"><?php echo $stars; ?></div>
          <div class="identity">
            <?php if ($avatar_url) : ?>
              <div class="avatar"><img src="<?php echo esc_url($avatar_url); ?>" alt="" loading="lazy" /></div>
            <?php else : ?>
              <div class="avatar">👤</div>
            <?php endif; ?>
            <div class="name"><?php echo esc_html($name); ?></div>
            <span class="verified"><?php _e('Επιβεβαιωμένο','your-textdomain'); ?></span>
          </div>
          <?php if (!empty($review['headline'])) : ?>
            <div class="headline"><?php echo esc_html($review['headline']); ?></div>
          <?php endif; ?>
          <div class="content"><?php echo esc_html($text); ?></div>
        </article>
      <?php endforeach; endif; ?>
    </div>

  </div>

  <!-- Controls: one CTA row, reused per tab -->
  <div class="container basic-reviews-section-container" style="width:100%;max-width:1100px;margin-top:30px!important;margin:0 auto;">
    <div class="cta-button" style="background:transparent;padding:0;justify-content:left;">
      <a class="cta-button2 button button--xl"
         style="margin:0 auto;text-align:left;background:black;font-family:'Roboto',sans-serif;color:#fff;text-transform:none;font-size:15px;padding:10px 25px;"
         href="#">Načíst více</a>
    </div>
    <div id="reviews-loading" style="display:none;text-align:center;padding:15px;">
      <div class="loader"></div>
    </div>
  </div>
</section>

<script>
  document.addEventListener('DOMContentLoaded', function(){
    // Data from PHP (already include product_title/product_url/assigned_date/avatar_url)
    const chunksProduct = <?php echo json_encode($chunks_product); ?>;
    const chunksShip    = <?php echo json_encode($chunks_ship); ?>;

    let nextProduct = 0;
    let nextShip    = 0;

    const tabs    = document.querySelectorAll('.reviews-tab');
    const gridP   = document.getElementById('reviews-grid-product');
    const gridS   = document.getElementById('reviews-grid-shipping');
    const seeMore = document.querySelector('.cta-button2');
    const loader  = document.getElementById('reviews-loading');

    let activeTab = 'product';

    function setTab(tab){
      activeTab = tab;
      tabs.forEach(t=>{
        if(t.dataset.tab === tab){ t.classList.add('is-active'); t.style.background='#00000008'; t.style.borderColor='#e6e6e6'; }
        else{ t.classList.remove('is-active'); t.style.background='transparent'; t.style.borderColor='transparent'; }
      });
      if(tab === 'product'){ gridP.style.display='grid'; gridS.style.display='none'; }
      else{ gridP.style.display='none'; gridS.style.display='grid'; }

      const moreAvail = tab === 'product'
        ? (nextProduct < (chunksProduct?.length || 0))
        : (nextShip < (chunksShip?.length || 0));
      if (seeMore) seeMore.style.display = moreAvail ? 'inline-block' : 'none';
    }

    setTab('product');
    tabs.forEach(btn => btn.addEventListener('click', ()=> setTab(btn.dataset.tab)));

    // Escape helper
    const esc = (str) => String(str ?? '').replace(/[&<>"']/g, s => ({
      '&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#039;'
    }[s]));

    function avatarHtml(avatarUrl){
      if(avatarUrl){
        return `<div class="avatar"><img src="${esc(avatarUrl)}" alt="" loading="lazy" /></div>`;
      }
      return `<div class="avatar">👤</div>`;
    }

    // Append a chunk of cards into a grid
    function appendChunk(grid, chunk){
      chunk.forEach(function(review){
        const article = document.createElement('article');
        article.className = 'review-card is-new';

        const url       = review.product_url   || '#';
        const title     = review.product_title || '<?php echo esc_js($rv_fallback_title); ?>';
        const name      = review.name          || 'Ανώνυμος';
        const text      = review.text          || '';
        const headline  = review.headline      || '';
        const date      = review.assigned_date || '';
        const avatarUrl = review.avatar_url    || '';

        article.innerHTML = `
          <div class="card-top">
            <h3 class="product-title"><a href="${esc(url)}">${esc(title)}</a></h3>
            <div class="date">${esc(date)}</div>
          </div>
          <div class="stars">★★★★★</div>
          <div class="identity">
            ${avatarHtml(avatarUrl)}
            <div class="name">${esc(name)}</div>
            <span class="verified"><?php _e('Επιβεβαιωμένο','your-textdomain'); ?></span>
          </div>
          ${headline ? `<div class="headline">${esc(headline)}</div>` : ''}
          <div class="content">${esc(text)}</div>
        `;
        grid.appendChild(article);
      });
    }

    seeMore && seeMore.addEventListener('click', function(e){
      e.preventDefault();
      seeMore.style.display='none';
      loader.style.display='block';

      setTimeout(function(){
        if(activeTab === 'product' && nextProduct < (chunksProduct?.length || 0)){
          appendChunk(gridP, chunksProduct[nextProduct]);
          nextProduct++;
        }else if(activeTab === 'shipping' && nextShip < (chunksShip?.length || 0)){
          appendChunk(gridS, chunksShip[nextShip]);
          nextShip++;
        }
        loader.style.display='none';
        const moreAvail = activeTab === 'product'
          ? (nextProduct < (chunksProduct?.length || 0))
          : (nextShip < (chunksShip?.length || 0));
        if(moreAvail) seeMore.style.display='inline-block';
      }, 400);
    });
  });
</script>

<!-- new review styling -->
<style>
/* ===== Reviews: Full corrected CSS ===== */

/* Section + container */
#reviews-section{
  font-family: "Roboto", system-ui, -apple-system, Segoe UI, Arial, sans-serif;
  background:#f9f9f9;
}
.basic-reviews-section-container{
  max-width:1440px;
  margin:0 auto;
  padding:0 0px;
}

/* Tabs */
.reviews-tabs{ display:flex; gap:18px; border-bottom:1px solid #eee; margin-bottom:18px; }
.reviews-tab{
  appearance:none; background:transparent; border:1px solid transparent; border-bottom:0;
  padding:8px 14px; font-weight:700; cursor:pointer;
}
.reviews-tab.is-active{ background:#00000008; border-color:#e6e6e6; }

/* Grid */
.reviews-grid{
  display:grid;
  grid-template-columns:repeat(3, 1fr);
  gap:10px;
  width:100%;
}
@media (max-width:1100px){
  .reviews-grid{ grid-template-columns:repeat(2, 1fr); }
}
@media (max-width:640px){
  .reviews-grid{ grid-template-columns:1fr; }
}

/* Card */
.review-card{
  width:100%;
  height:100%;
  background:#fff;
  border:1px solid #efefef;
  border-radius:4px;
  box-shadow: 0px 4px 16px rgba(0, 0, 0, 0.1);
  padding:18px 20px;
  display:flex;
  flex-direction:column;
}

/* Card top */
.review-card .card-top{
  display:flex; align-items:flex-start; justify-content:space-between; gap:12px;
  margin:-2px 0 6px;
}
.review-card .product-title{
  margin:0; font-weight:800; font-size:16px; line-height:1.25;
}
.review-card .product-title a{
  color:#0e0e0e; text-decoration:underline; text-underline-offset:2px;
}
.review-card .date{
  color:#8c8c8c; font-size:13px; white-space:nowrap; margin-top:2px;
}

/* Stars */
.review-card .stars{
  letter-spacing:3px; font-size:18px; color:#0f0f0f; margin:2px 0 10px;
}

/* Identity */
.review-card .identity{

  display:flex;
  align-items:flex-start;   /* ⬅️ top-align items */
  gap:12px;
  margin:2px 0 12px;


}
.review-card .avatar{
  width:32px; height:32px;
  border:1px solid #dfdfdf;
  border-radius:0px;
  display:flex; align-items:center; justify-content:center;
  font-size:18px; color:#000; background:#fff;
  overflow:hidden;
}
.review-card .avatar img{
  width:100%;
  height:100%;
  object-fit:cover;
  display:block;
}
.review-card .name{ font-weight:700; color:#111; font-size:15px; }
.review-card .verified{
  display:inline-block; background:#0f0f0f; color:#fff;
  font-size:12px; font-weight:700; line-height:1;
  padding:5px 8px 4px; border-radius:3px; margin-left:6px;
}

/* Headline + body */
.review-card .headline{ font-weight:800; font-size:16px; color:#111; margin:6px 0 6px; }
.review-card .content{ color:#2b2b2b; font-size:15px; line-height:1.7; }

/* Reveal for appended cards */
.review-card.is-new{ animation:rv-fade .28s ease-out both; }
@keyframes rv-fade{ from{opacity:0; transform:translateY(6px);} to{opacity:1; transform:none;} }

/* Loader */
#reviews-loading .loader{
  width:28px; height:28px; border:3px solid #e6e6e6; border-top-color:#111; border-radius:50%;
  margin:0 auto; animation:rv-spin .75s linear infinite;
}
@keyframes rv-spin{ to{ transform:rotate(360deg);} }



/* Default avatar (placeholder) stays 32x32 */
.review-card .avatar{
  width:32px;
  height:32px;
  border:1px solid #dfdfdf;
  border-radius:0px;
  display:flex;
  align-items:center;
  justify-content:center;
  font-size:18px;
  color:#000;
  background:#fff;
  overflow:hidden;
}

/* If avatar contains a real image -> make it 80x80 */
.review-card .avatar:has(img){
  width:250px;
  height:250px;
  font-size:0; /* hide any accidental text spacing */
  align-items:stretch;
  justify-content:stretch;
}

.review-card .avatar img{
  width:100%;
  height:100%;
  object-fit:cover;
  display:block;
}

/* ONLY reviews with real image */
.review-card .identity:has(.avatar img){
  display:block;              /* ⬅️ image gets own row */
}

/* Real image wrapper */
.review-card .avatar:has(img){
  width:100%;
  height:auto;
  border:none;
  margin-bottom:10px;
}

/* Real image itself */
.review-card .avatar img{
  width:100%;
  max-width:320px;
  height:auto;
  display:block;
  object-fit:cover;
  border:1px solid #dfdfdf;
  border-radius:4px;
}

/* Name + verified BELOW image */
.review-card .identity:has(.avatar img) .name,
.review-card .identity:has(.avatar img) .verified{
  display:inline-block;
  vertical-align:middle;
}


@media (max-width: 991px){

  /* ONLY reviews with real image */
  .review-card .avatar:has(img){
    max-width:100%;
  }

  .review-card .avatar img{
    width:100%;        /* ✅ full width on mobile */
    max-width:100%;
    height:auto;
  }

}


</style>






<?php
$faq_list = get_field('faq_list', 'option');
$faq_list2 = get_field('faq_list_2', 'option');
$faq_list3 = get_field('faq_list_3', 'option');

$is_ortopas_faq    = ( function_exists('noriks_is_type') && noriks_is_type('ortopas') );
$is_controlpro_faq = ( function_exists('noriks_is_type') && noriks_is_type('controlpro') );
$is_bunion_faq     = ( function_exists('noriks_is_type') && noriks_is_type('bunion') );
$is_fisiorest_faq  = ( function_exists('noriks_is_type') && noriks_is_type('fisiorest') );
$is_norikshers_faq = ( function_exists('noriks_is_type') && noriks_is_type('norikshers') );
$is_leakboxers_faq = ( function_exists('noriks_is_type') && noriks_is_type('leakboxers') );
$is_kompmajice_faq = ( function_exists('noriks_is_type') && noriks_is_type('kompresijske-majice') );
$is_jastuk_faq     = ( function_exists('noriks_is_type') && noriks_is_type('ortopedski-jastuk') );
$is_kidsnest_faq   = ( function_exists('noriks_is_type') && noriks_is_type('kidsnest') );
$is_kneefix_faq   = ( function_exists('noriks_is_type') && noriks_is_type('kneefix') );

// NORIKS FIT (kompresijska/oblikujuća majica) — FAQ o izdelku (prevod, NORIKS FIT) — Greek.
$kompmajice_faq = array(
  array( 'questioon' => 'Για ποιον προορίζεται το NORIKS FIT;', 'answer' => 'Το NORIKS FIT δημιουργήθηκε για άνδρες που θέλουν πιο λεπτή εμφάνιση, να ανακτήσουν την αυτοπεποίθηση στο σώμα τους, να διορθώσουν τη στάση τους, να νιώθουν πιο ενεργητικοί κατά τη διάρκεια της ημέρας και να δείχνουν πιο αδύνατοι κάτω από οποιοδήποτε ρούχο.' ),
  array( 'questioon' => 'Πώς ακριβώς λειτουργεί το φανελάκι NORIKS FIT;', 'answer' => 'Το NORIKS FIT χρησιμοποιεί προηγμένο ιοντικό ύφασμα συμπίεσης που ενεργοποιεί τη φυσική απόκριση του σώματος. Οι μικρο-υφασμένες ίνες ενισχύουν την υγιή κυκλοφορία και σας βοηθούν να διατηρείτε όρθια στάση από το πρωί έως το βράδυ. Με τακτική χρήση προσφέρει εμφανώς πιο διαμορφωμένο κορμό, καλύτερη ευθυγράμμιση της σπονδυλικής στήλης και περισσότερη αυτοπεποίθηση.' ),
  array( 'questioon' => 'Πόσο γρήγορα θα δω αποτελέσματα;', 'answer' => 'Κάθε σώμα είναι διαφορετικό, αλλά οι περισσότεροι πελάτες αναφέρουν ορατή αλλαγή μέσα στις πρώτες 30 ημέρες. Για το καλύτερο αποτέλεσμα, φοράτε το NORIKS FIT καθημερινά και συνδυάστε το με ισορροπημένη διατροφή και τακτική κίνηση.' ),
  array( 'questioon' => 'Φαίνεται κάτω από το πουκάμισο;', 'answer' => 'Όχι. Το NORIKS FIT είναι λεπτό, διακριτικό και αόρατο κάτω από οποιοδήποτε πουκάμισο, ενώ ταυτόχρονα διαμορφώνει την κοιλιά και το στήθος και στηρίζει τη στάση του σώματος.' ),
  array( 'questioon' => 'Πώς πλένεται και από τι είναι κατασκευασμένο;', 'answer' => 'Είναι κατασκευασμένο από 80 % νάιλον και 20 % ελαστάνη. Πλένετέ το σε κρύο, απαλό πρόγραμμα για να διατηρήσετε τη συμπίεση και να παρατείνετε τη διάρκεια ζωής του υφάσματος.' ),
);

// NORIKS LEAK BOXERS (μποξεράκια ακράτειας) — FAQ o izdelku (prevod, NORIKS) — Greek.
$leakboxers_faq = array(
  array( 'questioon' => 'Γιατί περισσότεροι από 123.000 άνδρες επέλεξαν το NORIKS;', 'answer' => 'Τα NORIKS είναι τα πιο απορροφητικά πλενόμενα μποξεράκια για ανδρική ακράτεια: συγκρατούν έως 300 ml, είναι χωρίς βλαβερές ουσίες, πλενόμενα και επαναχρησιμοποιήσιμα (οικολογική εναλλακτική στις σερβιέτες μίας χρήσης), σχεδιασμένα για άνεση και αυτοπεποίθηση όλη την ημέρα. Το 87 % των πελατών παραγγέλνει ξανά μετά την πρώτη αγορά.' ),
  array( 'questioon' => 'Πόσο απορροφούν;', 'answer' => 'Έως 300 ml — σχεδόν 3 φορές περισσότερο από τα περισσότερα προϊόντα της αγοράς. Χάρη στον πυρήνα PureDry™ 7 στρωμάτων, το υγρό απορροφάται στιγμιαία και κλειδώνεται βαθιά μέσα, το δέρμα μένει στεγνό και το εξωτερικό στρώμα είναι αδιάβροχο.' ),
  array( 'questioon' => 'Φαίνονται κάτω από τα ρούχα;', 'answer' => 'Όχι. Τα μποξεράκια NORIKS είναι λεπτά, διακριτικά και ελαστικά — μοιάζουν και νιώθουν σαν κανονικό εσώρουχο, χωρίς όγκο και χωρίς αίσθηση «πάνας».' ),
  array( 'questioon' => 'Πώς πλένονται;', 'answer' => 'Πλένετε στους 30–40 °C, χωρίς μαλακτικό και χλωρίνη, και στεγνώνετε στον αέρα. Διατηρούν την απορροφητικότητά τους για εκατοντάδες πλυσίματα.' ),
  array( 'questioon' => 'Είναι διακριτική η αποστολή;', 'answer' => 'Ναι. Όλες οι παραγγελίες αποστέλλονται σε ουδέτερη, διακριτική συσκευασία χωρίς ορατές ενδείξεις περιεχομένου, για να προστατεύσουμε την ιδιωτικότητά σας.' ),
  array( 'questioon' => 'Από τι είναι κατασκευασμένα;', 'answer' => 'Εξωτερικό στρώμα από ίνα μπαμπού με ελαστάνη, απορροφητικός πυρήνας 7 στρωμάτων από τεχνικές μικροΐνες και αδιάβροχη διαπνέουσα μεμβράνη.' ),
);

// ErgoSit ortopedski jastuk — FAQ o izdelku (NORIKS) — Greek.
$jastuk_faq = array(
  array( 'questioon' => 'Πώς ανακουφίζει το NORIKS ErgoSit τον πόνο στο κάθισμα;', 'answer' => 'Το ErgoSit διαθέτει εγκοπή για τον κόκκυγα που αφαιρεί την άμεση πίεση από το κοκκυγικό οστό και το ισχιακό νεύρο, ενώ το ανατομικό σχήμα από αφρό μνήμης υψηλής πυκνότητας κατανέμει το βάρος ομοιόμορφα σε γοφούς και μηρούς. Έτσι αποφορτίζονται τα ευαίσθητα σημεία και στηρίζεται μια υγιής, όρθια στάση.' ),
  array( 'questioon' => 'Πού μπορώ να χρησιμοποιήσω το μαξιλάρι;', 'answer' => 'Οπουδήποτε κάθεστε — στο αυτοκίνητο, στην καρέκλα γραφείου, στην καρέκλα τραπεζαρίας, σε αναπηρικό αμαξίδιο ή στο σπίτι. Η σταθερή αντιολισθητική βάση το κρατά στη θέση του, ώστε η άνεση να σας ακολουθεί όλη την ημέρα.' ),
  array( 'questioon' => 'Ξεφουσκώνει ο αφρός με τον καιρό;', 'answer' => 'Όχι. Το ErgoSit χρησιμοποιεί αφρό μνήμης υψηλής πυκνότητας που διατηρεί το σχήμα και τη σταθερότητά του ακόμη και μετά από μακροχρόνια καθημερινή χρήση, σε αντίθεση με τα φθηνά μαξιλάρια που ξεφουσκώνουν γρήγορα.' ),
  array( 'questioon' => 'Πλένεται η θήκη;', 'answer' => 'Ναι. Η θήκη αφαιρείται και μπορεί να πλυθεί στο πλυντήριο, ώστε το μαξιλάρι να μένει φρέσκο και καθαρό. Το ύφασμα είναι διαπνέον και υποαλλεργικό.' ),
  array( 'questioon' => 'Ταιριάζει στην καρέκλα ή στο κάθισμά μου;', 'answer' => 'Το ErgoSit έχει καθολικό σχήμα και ταιριάζει στα περισσότερα καθίσματα αυτοκινήτου, σε καρέκλες γραφείου και κουζίνας, καθώς και σε αναπηρικά αμαξίδια. Δεν υπάρχουν μεγέθη — ένα μοντέλο ταιριάζει σε όλους.' ),
  array( 'questioon' => 'Σε πόσο χρόνο θα νιώσω διαφορά;', 'answer' => 'Οι περισσότεροι χρήστες νιώθουν λιγότερη πίεση στον κόκκυγα και πιο άνετο κάθισμα ήδη από την πρώτη ημέρα. Για καλύτερη στάση και λιγότερο πόνο στη μέση, το αποτέλεσμα χτίζεται επιπλέον με την τακτική χρήση.' ),
  array( 'questioon' => 'Υπάρχει εγγύηση επιστροφής χρημάτων;', 'answer' => 'Ναι, κάθε NORIKS ErgoSit συνοδεύεται από εγγύηση άνεσης 30 ημερών. Αν δεν νιώσετε λιγότερο πόνο και περισσότερη άνεση, επικοινωνήστε μαζί μας και θα το τακτοποιήσουμε.' ),
);

// KidsNest παιδικό μαξιλάρι — FAQ o izdelku (NORIKS, ublazene tvrdnje) — Greek.
$kneefix_faq = array(
  array(
    'questioon' => 'Είναι ο KneeFix κατάλληλος για καθημερινή χρήση;',
    'answer'    => 'Ναι. Ο NORIKS KneeFix σχεδιάστηκε ακριβώς για τις καθημερινές κινήσεις — περπάτημα, δουλειά, ανέβασμα σκάλας ή παρατεταμένη ορθοστασία.',
  ),
  array(
    'questioon' => 'Μπορώ να ρυθμίσω μόνος μου τη συμπίεση;',
    'answer'    => 'Ναι. Με τον ενσωματωμένο τροχό ακριβείας ρυθμίζετε μόνοι σας τη συμπίεση — όση στήριξη σας είναι άνετη.',
  ),
  array(
    'questioon' => 'Γλιστράει ο νάρθηκας στο περπάτημα;',
    'answer'    => 'Ο KneeFix έχει αντιολισθητικό άκρο σιλικόνης που βοηθά να μειωθεί το γλίστρημα και το τσαλάκωμα κατά τη χρήση.',
  ),
  array(
    'questioon' => 'Μπορώ να φοράω τον νάρθηκα κάτω από τα ρούχα;',
    'answer'    => 'Ναι. Η ευέλικτη και λεπτή γραμμή επιτρέπει άνετη χρήση κάτω από τα περισσότερα καθημερινά ρούχα.',
  ),
  array(
    'questioon' => 'Ταιριάζει ο νάρθηκας και στα δύο γόνατα;',
    'answer'    => 'Κατά την παραγγελία επιλέγετε πλευρά (αριστερά ή δεξιά), ώστε ο νάρθηκας να εφαρμόζει ακριβώς στο γόνατο που θέλετε να στηρίξετε.',
  ),
  array(
    'questioon' => 'Μπορώ να τον φοράω για μεγάλο διάστημα;',
    'answer'    => 'Ο νάρθηκας σχεδιάστηκε για καθημερινή χρήση. Πολλοί πελάτες τον φορούν στη δουλειά, στη βόλτα και στις καθημερινές δραστηριότητες.',
  ),
  array(
    'questioon' => 'Πώς επιλέγω μέγεθος;',
    'answer'    => 'Τα μεγέθη καθορίζονται με βάση το σωματικό βάρος: M (50–75 kg), L (76–90 kg), XL (91–110 kg) και 2XL (110 kg+).',
  ),
);

$kidsnest_faq = array(
  array( 'questioon' => 'Πόσο γρήγορα θα δω ότι σταματά η αναπνοή από το στόμα;', 'answer' => 'Οι περισσότεροι γονείς παρατηρούν πιο ήσυχη αναπνοή και λιγότερα ξυπνήματα με ανοιχτό στόμα μέσα στις πρώτες 5–7 νύχτες. Έως τη 14η νύχτα, στα περισσότερα παιδιά το ροχαλητό ηρεμεί και τα χείλη μένουν κλειστά. Την πλήρη διαφορά — εμφανώς καλύτερη θέση και πιο ήρεμο ύπνο — οι γονείς την περιγράφουν συνήθως γύρω στην 21η έως 30ή ημέρα. Χρησιμοποιήστε το κάθε νύχτα.' ),
  array( 'questioon' => 'Για ποια ηλικία προορίζεται το KidsNest;', 'answer' => 'Το KidsNest διατίθεται σε τρία μεγέθη: 1–3, 3–9 και 9–14 ετών. Το πιο σημαντικό παράθυρο είναι μεταξύ 3 και 9 ετών, όταν ο ουρανίσκος και η γνάθος αναπτύσσονται πιο έντονα — αλλά κάθε ηλικία έχει το δικό της μέγεθος και το δικό της όφελος.' ),
  array( 'questioon' => 'Είναι ασφαλές; Τι έχει μέσα;', 'answer' => 'Το KidsNest είναι κατασκευασμένο από υποαλλεργικό αφρό μνήμης — χωρίς φορμαλδεΰδη, βαρέα μέταλλα και BPA. Είναι ανθεκτικό στα ακάρεα και διαπνέον, ενώ η θήκη αφαιρείται και πλένεται στο πλυντήριο.' ),
  array( 'questioon' => 'Θα το χρησιμοποιήσει πραγματικά το παιδί μου;', 'answer' => 'Ναι. Το εργονομικό σχήμα νιώθει σαν στήριξη, όχι σαν κάτι παράξενο — τα περισσότερα παιδιά συνηθίζουν σε 1–2 νύχτες. Οι γονείς συχνά αναφέρουν ότι μετά την πρώτη εβδομάδα τα παιδιά δεν θέλουν να κοιμηθούν χωρίς αυτό. Η δομή 3 ζωνών αγκαλιάζει φυσικά το κεφάλι — δεν υπάρχει «σωστός τρόπος», δεν υπάρχει μάχη πριν τον ύπνο.' ),
  array( 'questioon' => 'Λειτουργεί αν το παιδί μου ήδη αναπνέει από το στόμα;', 'answer' => 'Ναι — ακριβώς για αυτά τα παιδιά σχεδιάστηκε. Η δομή 3 ζωνών βοηθά να αποτραπεί η κλίση του κεφαλιού προς τα πίσω, εξαιτίας της οποίας ανοίγει το στόμα στον ύπνο. Στα περισσότερα παιδιά, μέσα σε 7–14 νύχτες τα χείλη κλείνουν φυσικά και η αναπνοή από τη μύτη επανέρχεται.' ),
  array( 'questioon' => 'Τι γίνεται αν δεν βοηθήσει το παιδί μου;', 'answer' => 'Αφήστε το παιδί να κοιμηθεί στο KidsNest για 30 νύχτες. Αν δεν δείτε διαφορά — λιγότερη αναπνοή από το στόμα, πιο ήσυχες νύχτες, πιο ήρεμο ύπνο — επικοινωνήστε μαζί μας και σας επιστρέφουμε τα χρήματα. Χωρίς ερωτήσεις και χωρίς ψιλά γράμματα.' ),
);

// Korektor haluksa — FAQ o izdelku (prevod, NORIKS) — Greek.
$bunion_faq = array(
  array( 'questioon' => 'Πόσο γρήγορα θα νιώσω καλύτερα;', 'answer' => 'Περίπου 30 λεπτά — τόσος χρόνος χρειάζεται για να ανακουφιστεί η δυσφορία. Με τακτική χρήση επί δύο εβδομάδες θα νιώσετε σημαντική ανακούφιση στις καθημερινές δραστηριότητες, όπως το περπάτημα, το στάσιμο ή ο ύπνος.' ),
  array( 'questioon' => 'Πόσο γρήγορα θα δω διαφορά στο κότσι;', 'answer' => 'Ανάλογα με τη σοβαρότητα του κότσι, οι περισσότεροι πελάτες βλέπουν ορατή βελτίωση μετά από 4–8 εβδομάδες. Ήπιο κότσι: 4 εβδομάδες. Μέτριο κότσι: 4 εβδομάδες. Σοβαρό κότσι: 8 εβδομάδες.' ),
  array( 'questioon' => 'Μπορεί να φορεθεί μέσα στα παπούτσια; Μπορώ να περπατώ με αυτό;', 'answer' => 'Όχι, δεν χωράει μέσα στο παπούτσι. Ναι, μπορείτε να περπατάτε με αυτό. Ωστόσο είναι σχεδιασμένο για ξεκούραση — όταν ξαπλώνετε στον καναπέ, βλέπετε τηλεόραση, διαβάζετε ή κοιμάστε.' ),
  array( 'questioon' => 'Τι γίνεται αν με ενοχλεί;', 'answer' => 'Είναι απολύτως φυσιολογικό! Ο διορθωτής NORIKS είναι σχεδιασμένος αρκετά σταθερά ώστε να ευθυγραμμίζει την άρθρωση του δαχτύλου, να σταματά τη φλεγμονή και να μειώνει τη δυσφορία. Ίσως χρειαστείτε 1–2 συνεδρίες για να προσαρμοστείτε, και μετά θα νιώθετε πολύ καλύτερα!' ),
  array( 'questioon' => 'Για πόση ώρα να το χρησιμοποιώ;', 'answer' => 'Συνιστούμε να ξεκινήσετε με 30 λεπτά την ημέρα και να αυξάνετε σταδιακά έως και συνεδρία 1 έως 3 ωρών. Μόλις νιώσετε άνετα, μπορείτε να αρχίσετε να το φοράτε και στον ύπνο. Φορέστε το ενώ ξεκουράζεστε — στον καναπέ, μπροστά στην τηλεόραση, διαβάζοντας ή κοιμώμενοι.' ),
  array( 'questioon' => 'Θα βοηθήσει στη δική μου συγκεκριμένη περίπτωση;', 'answer' => 'Ο διορθωτής NORIKS είναι ιδανικός για: ανακούφιση της δυσφορίας που επηρεάζει τις καθημερινές δραστηριότητες, όπως το περπάτημα ή το στάσιμο· ανακούφιση της δυσφορίας από το κότσι κατά την ξεκούραση ή τον ύπνο· αντιμετώπιση του κότσι σε πρώιμο στάδιο που ίσως εξελίσσεται· κότσι που επανεμφανίστηκε μετά από εγχείρηση· υποστήριξη σε σοβαρότερο κότσι πριν από εγχείρηση· και ως αποτελεσματική μη χειρουργική επιλογή.' ),
  array( 'questioon' => 'Θα ταιριάξει στο πόδι μου; Υπάρχει αριστερή και δεξιά πλευρά;', 'answer' => 'Ανεξάρτητα από το μέγεθος του ποδιού — από το μικρότερο παιδικό έως το μεγάλο πέλμα ενήλικα — ο διορθωτής NORIKS εφαρμόζει άνετα. Δεν υπάρχει πλευρά! Χάρη στον ευέλικτο σχεδιασμό του, προσαρμόζεται εξίσου εύκολα σε αριστερό ή δεξί πόδι.' ),
);

// Ortopedski pas — FAQ o izdelku (prevod, NORIKS) — Greek.
$ortopas_faq = array(
  array( 'questioon' => 'Πόσο γρήγορα νιώθω ανακούφιση από τον πόνο;', 'answer' => 'Πολλοί χρήστες νιώθουν αισθητή ανακούφιση από την ισχιαλγία και τους πόνους στη μέση αμέσως μόλις φορέσουν τη ζώνη NORIKS. Η στοχευμένη συμπίεσή της προσφέρει άμεση στήριξη, σταθεροποιεί τη σπονδυλική στήλη και μειώνει την πίεση στα νεύρα. Για μακροχρόνιο αποτέλεσμα, συνιστούμε να φοράτε τη ζώνη με συνέπεια σύμφωνα με τις οδηγίες τουλάχιστον δύο εβδομάδες. Με τον καιρό, με σωστή χρήση και υγιείς συνήθειες, μπορείτε να νιώσετε μόνιμη ανακούφιση και καλύτερη κινητικότητα.' ),
  array( 'questioon' => 'Πώς τοποθετώ σωστά τη ζώνη;', 'answer' => 'Φορέστε τη ζώνη NORIKS γύρω από τα ισχία, λίγο κάτω από τη γραμμή της μέσης. Πρέπει να βρίσκεται πάνω από την περιοχή του ιερού οστού (κάτω μέση, ακριβώς πάνω από τους γλουτούς) και κάτω από τη λαγόνια ακρολοφία (πάνω μέρος των πλαϊνών ισχίων). Για περισσότερες πληροφορίες, δείτε τις οδηγίες χρήσης.' ),
  array( 'questioon' => 'Θα αδυνατίσει η ζώνη τους μυς μου;', 'answer' => 'Όχι, η ζώνη NORIKS δεν αδυνατίζει τους μυς όπως ένας κηδεμόνας μέσης. Απλώς βοηθά να κρατηθούν μαζί οι ιερολαγόνιες αρθρώσεις και αποκαθιστά τη φυσιολογική τάση των συνδέσμων. Μπορείτε να τη φοράτε εβδομάδες ή μήνες χωρίς φόβο μυϊκής ατροφίας.' ),
  array( 'questioon' => 'Μπορώ να φοράω τη ζώνη και στον ύπνο;', 'answer' => 'Ναι, μπορείτε να τη φοράτε και τη νύχτα. Η διάρκεια χρήσης δεν είναι περιορισμένη και η παρατεταμένη χρήση δεν έχει αρνητικές επιπτώσεις.' ),
  array( 'questioon' => 'Πόσο σφιχτά να την τοποθετήσω;', 'answer' => 'Η ζώνη πρέπει να εφαρμόζει σφιχτά, αλλά όχι υπερβολικά, ώστε να αποφεύγετε τη δυσφορία. Πρέπει να κινείστε άνετα χωρίς η ζώνη να χαράζει ή να γλιστράει. Η ένταση ρυθμίζεται εύκολα με τους ελαστικούς ιμάντες.' ),
  array( 'questioon' => 'Σε ποιους τη συνιστάτε;', 'answer' => 'Σε όλους όσους αντιμετωπίζουν πόνους στη μέση, ισχιαλγία, μυϊκή ένταση, κήλη μεσοσπονδύλιου δίσκου, πόνους στα ισχία ή τη λεκάνη και προβλήματα της ιερολαγόνιας άρθρωσης. Ανεξάρτητα από ηλικία, φύλο, ύψος και βάρος.' ),
  array( 'questioon' => 'Υπάρχει εγγύηση επιστροφής χρημάτων;', 'answer' => 'Προσφέρουμε εγγύηση ικανοποίησης! Αν δεν είστε ικανοποιημένοι με τη ζώνη NORIKS, επικοινωνήστε μαζί μας στο info@noriks.com για επιστροφή και αποζημίωση εντός 30 ημερών. Η προθεσμία μετρά από την παραλαβή της ζώνης.' ),
);

// NeckRelax — FAQ o izdelku (prevod, NORIKS) — Greek.
$fisiorest_faq = array(
  array( 'questioon' => 'Πώς λειτουργεί το NORIKS NeckRelax;', 'answer' => 'Το NeckRelax συνδυάζει έλξη, θερμότητα και μασάζ με δόνηση, με εργονομικό σχεδιασμό από αφρό μνήμης. Αυτή η τεχνολογία τεντώνει τον αυχένα στη σωστή γωνία και αποφορτίζει την αυχενική μοίρα. Στη συνέχεια, το καταπραϋντικό ζεστό μασάζ ενισχύει τη ροή αίματος πλούσιου σε οξυγόνο και θρεπτικά συστατικά προς τους μυς, βοηθώντας στην αναγέννηση των ιστών.' ),
  array( 'questioon' => 'Σε τι είναι καλύτερο το NeckRelax από άλλες συσκευές;', 'answer' => 'Το NORIKS NeckRelax είναι ξεχωριστό γιατί συνδυάζει <strong>τρεις θεραπείες σε μία</strong> — θερμότητα, μασάζ και ήπια έλξη — που χαλαρώνουν τους μυς και επανευθυγραμμίζουν τον αυχένα για μακροχρόνια ανακούφιση. Επιπλέον, είναι <strong>ασύρματο, ασφαλές για ύπνο και τυλιγμένο σε δροσερό μετάξι</strong> για άνεση που δεν θα βρείτε αλλού.' ),
  array( 'questioon' => 'Πώς χρησιμοποιείται το NeckRelax;', 'answer' => '1. Φορτίστε το με το παρεχόμενο καλώδιο USB-C και τον φορτιστή για περίπου 4 έως 6 ώρες. 2. Κρατήστε το κουμπί μασάζ ή θερμότητας για 5 δευτερόλεπτα, μέχρι να ανάψει η λυχνία. 3. Πατώντας ξανά τα κουμπιά αλλάζετε την ταχύτητα μασάζ και τις ρυθμίσεις θερμότητας. 4. Απολαύστε ένα χαλαρωτικό μασάζ!' ),
  array( 'questioon' => 'Για πόση ώρα να χρησιμοποιώ το NeckRelax;', 'answer' => 'Συνιστούμε να ξεκινήσετε με 15 λεπτά, ώστε να προσαρμοστεί ο αυχένας. Με τον καιρό μπορείτε να φτάσετε σε πλήρη συνεδρία. Ενδεικτικά: ένας κύκλος ήπιας θερμότητας, μασάζ και έλξης διαρκεί 30 λεπτά, που είναι συνήθως ο ιδανικός χρόνος για να χαλαρώσει ο αυχένας και να ανακτήσει τη φυσική του καμπύλη.' ),
  array( 'questioon' => 'Είναι ασύρματο το NeckRelax;', 'answer' => 'Ναι! Το NORIKS NeckRelax είναι εντελώς ασύρματο και επαναφορτιζόμενο για καθημερινή χρήση.' ),
  array( 'questioon' => 'Πώς καθαρίζεται το NeckRelax;', 'answer' => 'Το ύφασμα είναι ανθεκτικό σε λάδια και σκόνη, ωστόσο συνιστούμε να σκουπίζετε το NeckRelax μετά τη χρήση με ένα απολυμαντικό μαντηλάκι, καθώς το κάλυμμα του μαξιλαριού δεν πλένεται.' ),
  array( 'questioon' => 'Είναι ασφαλές για όλους;', 'answer' => 'Το NORIKS NeckRelax είναι σχεδιασμένο ώστε να ταιριάζει σε όλους, ανεξάρτητα από ηλικία ή φύλο. Ωστόσο, κάθε περίπτωση είναι διαφορετική. Για λεπτομερείς οδηγίες προσαρμοσμένες στις ανάγκες σας, συνιστούμε να συμβουλευτείτε τον γιατρό σας.' ),
  array( 'questioon' => 'Μπορώ να το επιστρέψω αν δεν δω αποτελέσματα;', 'answer' => 'Φυσικά! Προσφέρουμε πλήρη εγγύηση επιστροφής χρημάτων εντός 30 ημερών από την παράδοση, αν δεν είστε ικανοποιημένοι με το προϊόν. Γράψτε μας στο info@noriks.com και θα απαντήσουμε εντός 12 ωρών από την παραλαβή του μηνύματος!' ),
);

// NORIKS HERS (silikonske kolagenske trake za bore) — FAQ o izdelku (prevod, NORIKS HERS) — Greek.
$norikshers_faq = array(
  array( 'questioon' => 'Σε τι διαφέρει από τα κοινά αυτοκόλλητα ρυτίδων ή τις κρέμες για ουλές;', 'answer' => 'Τα περισσότερα αυτοκόλλητα ρυτίδων είναι από χαρτί ή υδροκολλοειδές, ενώ οι κρέμες για ουλές συχνά παραμένουν μόνο στην επιφάνεια του δέρματος. Το NORIKS HERS χρησιμοποιεί σιλικόνη κλινικής ποιότητας, την οποία οι δερματολόγοι εμπιστεύονται εδώ και χρόνια για να βελτιώνουν ορατά την υφή των ουλών και την ελαστικότητα του δέρματος — και τώρα εφαρμόζεται και για τη μείωση των ρυτίδων.' ),
  array( 'questioon' => 'Μπορεί πραγματικά μία ταινία να δρα και στις ρυτίδες και στις ουλές;', 'answer' => 'Ναι, γιατί οι ρυτίδες και οι ουλές είναι και οι δύο σημάδια αποδόμησης του κολλαγόνου ή ασθενούς αναγέννησης του δέρματος. Η σιλικόνη υποστηρίζει τη διατήρηση της υγρασίας, την αναδόμηση του κολλαγόνου και την εξομάλυνση της υφής του δέρματος, κάτι που ωφελεί και τα δύο.' ),
  array( 'questioon' => 'Σε πόσο χρόνο θα δω αποτελέσματα;', 'answer' => 'Οι περισσότεροι χρήστες βλέπουν ορατή εξομάλυνση στις λεπτές γραμμές ήδη μετά από 1–3 χρήσεις, ενώ η εμφάνιση των ουλών βελτιώνεται μέσα σε 2–3 εβδομάδες τακτικής χρήσης. Οι βαθύτερες ουλές και ρυτίδες μπορεί να χρειαστούν περισσότερο χρόνο, αλλά τα αποτελέσματα χτίζονται με τον καιρό.' ),
  array( 'questioon' => 'Είναι ασφαλές για ευαίσθητο δέρμα ή δέρμα με τάση ακμής;', 'answer' => 'Απολύτως. Το NORIKS HERS είναι υποαλλεργικό, χωρίς λάτεξ και αρκετά απαλό για ευαίσθητες περιοχές, όπως γύρω από τα μάτια ή το στόμα, ακόμη και για σημάδια ακμής που επουλώνονται. Αν το δέρμα σας είναι πολύ αντιδραστικό, δοκιμάστε πρώτα σε μια μικρή περιοχή.' ),
  array( 'questioon' => 'Για πόση ώρα μπορώ να το φορώ;', 'answer' => 'Για καλύτερα αποτελέσματα, συνιστούμε να φοράτε το NORIKS HERS για 6–8 ώρες, τη νύχτα. Μπορείτε να το χρησιμοποιείτε και την ημέρα — απλώς φροντίστε το δέρμα από κάτω να είναι καθαρό, χωρίς λάδια ή ορούς.' ),
  array( 'questioon' => 'Πόσο διαρκεί ένα ρολό;', 'answer' => 'Ανάλογα με το πόσο συχνά και πού το χρησιμοποιείτε, ένα ρολό διαρκεί από 3 έως 6 εβδομάδες. Επειδή είναι επαναχρησιμοποιήσιμο, είναι πολύ πιο οικονομικό από τα αυτοκόλλητα μίας χρήσης ή τις κρέμες.' ),
  array( 'questioon' => 'Μένει στη θέση του όσο κοιμάμαι;', 'answer' => 'Ναι! Το NORIKS HERS έχει φιλική προς το δέρμα, ανθεκτική κόλλα που ακολουθεί τις κινήσεις σας. Είναι αναπνέον και μένει στη θέση του, ακόμη και για όσους κοιμούνται στο πλάι.' ),
  array( 'questioon' => 'Σε ποιες περιοχές μπορώ να το χρησιμοποιήσω;', 'answer' => 'Οπουδήποτε! Οι περισσότεροι πελάτες χρησιμοποιούν το NORIKS HERS σε: ρυτίδες μετώπου, μεσόφρυο, ρυτίδες χαμόγελου, ρυτίδες λαιμού, σημάδια μετά από ακμή, ουλές καισαρικής, ραγάδες, χειρουργικές ουλές ή ουλές τραυματισμού.' ),
  array( 'questioon' => 'Σε τι είναι καλύτερο το NORIKS HERS από τα φθηνά online αυτοκόλλητα;', 'answer' => 'Πολλά αυτοκόλλητα που πωλούνται online είναι χαμηλής ποιότητας, λεπτά ή έχουν κακή κόλλα. Το NORIKS HERS χρησιμοποιεί premium σιλικόνη, ελεγμένη σε εργαστήριο για ασφάλεια και ανθεκτικότητα, και μένει στη θέση του όλη τη νύχτα. Επιπλέον, προσφέρουμε αποκλειστική εξυπηρέτηση πελατών και ταχύτερη αντικατάσταση, αν χρειαστείτε βοήθεια.' ),
  array( 'questioon' => 'Υπάρχει εγγύηση επιστροφής χρημάτων;', 'answer' => 'Ναι, προσφέρουμε εγγύηση επιστροφής χρημάτων 30 ημερών χωρίς ρίσκο. Αν δεν είστε ικανοποιημένοι, απλώς επικοινωνήστε μαζί μας και θα το τακτοποιήσουμε.' ),
);

$controlpro_faq = array(
  array( 'questioon' => 'Πώς χρησιμοποιείται;', 'answer' => 'Καθίστε σε καρέκλα, τοποθετήστε τη συσκευή <strong>ανάμεσα στα γόνατα</strong> και πιέστε με αντίσταση. Συνιστώνται <strong>3 σετ των 10 επαναλήψεων ημερησίως</strong>, περίπου πέντε λεπτά.' ),
  array( 'questioon' => 'Χρειάζεται να εισαχθεί κάτι;', 'answer' => 'Όχι. Χωρίς αισθητήρες, χωρίς εισαγωγή. Η συσκευή λειτουργεί <strong>εκτός σώματος</strong>.' ),
  array( 'questioon' => 'Πότε να περιμένω αποτελέσματα;', 'answer' => 'Οι περισσότεροι χρήστες αναφέρουν πρώτες αλλαγές μετά από <strong>3 έως 6 εβδομάδες</strong> τακτικής εξάσκησης.' ),
  array( 'questioon' => 'Χρειάζεται μπαταρίες ή εφαρμογή;', 'answer' => 'Όχι. Η συσκευή είναι πλήρως μηχανική — χωρίς μπαταρίες, καλώδια και εφαρμογή. Διαθέτει μόνο <strong>μετρητή επαναλήψεων</strong>.' ),
  array( 'questioon' => 'Σε τι διαφέρει από τις συσκευές EMS;', 'answer' => 'Οι συσκευές EMS συσπούν τον μυ αντί για εσάς. Το ControlPro απαιτεί να <strong>κάνετε εσείς τη δουλειά</strong> με πραγματική αντίσταση.' ),
  array( 'questioon' => 'Είναι κατάλληλο μετά από επέμβαση προστάτη;', 'answer' => 'Ναι, πολλοί το χρησιμοποιούν ακριβώς μετά από επέμβαση προστάτη. Αν βρίσκεστε σε ανάρρωση, συμβουλευτείτε πρώτα τον γιατρό σας.' ),
  array( 'questioon' => 'Πώς καθαρίζεται;', 'answer' => 'Σκουπίστε με υγρό πανί και ήπιο καθαριστικό. Μην το βυθίζετε σε νερό.' ),
  array( 'questioon' => 'Πώς γίνεται η αποστολή;', 'answer' => 'Η αποστολή είναι <strong>διακριτική</strong>, σε ουδέτερο κουτί χωρίς ένδειξη περιεχομένου.' ),
  array( 'questioon' => 'Μπορώ να το επιστρέψω;', 'answer' => 'Ναι, έχετε <strong>30 ημέρες</strong> για επιστροφή χρημάτων. Αρκεί ένα e-mail, χωρίς έντυπα.' ),
);

$is_cloath_faq = ( function_exists('noriks_is_type') && noriks_is_type('cloath') );
$cloath_faq = array(
  array(
    'questioon' => 'Τι γίνεται αν δεν μείνω ικανοποιημένος;',
    'answer'    => 'Έχετε 30 ημέρες να δοκιμάσετε το πανί χωρίς ρίσκο. Αν δεν είστε ευχαριστημένοι με το αποτέλεσμα, γράψτε στην υποστήριξή μας και επιστρέφουμε τα χρήματα — χωρίς χαρτιά και χωρίς εξηγήσεις.',
  ),
  array(
    'questioon' => 'Από τι είναι φτιαγμένο το πανί;',
    'answer'    => 'Από πυκνό ύφασμα μικροϊνών με διπλή όψη: η χνουδωτή πλευρά μαζεύει βρωμιά και νερό, η διχτυωτή γυαλίζει. Η άκρη είναι ενισχυμένη με μαλακή ρέλια που δεν χαράζει.',
  ),
  array(
    'questioon' => 'Γιατί κοστίζει περισσότερο από τα κοινά πανιά;',
    'answer'    => 'Επειδή είναι πιο πυκνό και πιο βαρύ από τη συνηθισμένη μικροΐνα — απορροφά πολλαπλάσιο νερό, δεν αφήνει χνούδι και αντέχει εκατοντάδες πλύσεις. Ένα αντικαθιστά μια ολόκληρη σειρά φθηνών που ξεφτίζουν μετά από λίγες πλύσεις.',
  ),
  array(
    'questioon' => 'Πόσο διαρκεί σε σχέση με τα κοινά πανιά;',
    'answer'    => 'Με σωστή φροντίδα αντέχει εκατοντάδες χρήσεις. Τα πανιά του εμπορίου συνήθως μετά από 20 πλύσεις χάνουν πυκνότητα και αρχίζουν να αφήνουν γραμμές.',
  ),
  array(
    'questioon' => 'Αφήνει γραμμές ή λεκέδες;',
    'answer'    => 'Όχι. Λόγω της πυκνότητας και της διπλής όψης το νερό απορροφάται αντί να απλώνεται, οπότε τζάμια και καθρέφτες μένουν χωρίς γραμμές — και χωρίς χνούδι.',
  ),
  array(
    'questioon' => 'Πώς πλένεται καλύτερα;',
    'answer'    => 'Στο πλυντήριο στους 40 °C, με απορρυπαντικό χωρίς μαλακτικό (το μαλακτικό φράζει τις ίνες και μειώνει την απορρόφηση). Μη χρησιμοποιείτε χλωρίνη και μην το βάζετε στο στεγνωτήριο — στεγνώστε το στον αέρα.',
  ),
  array(
    'questioon' => 'Γιατί σε κάποια πλάνα το πανί φαίνεται πιο σκούρο;',
    'answer'    => 'Λόγω του φωτισμού. Το πανί είναι σκούρο γκρι με μαύρη ρέλια· σε δυνατό φως δείχνει πιο ανοιχτό και σε εσωτερικό χώρο πιο σκούρο.',
  ),
  array(
    'questioon' => 'Κάνει για δώρο;',
    'answer'    => 'Ναι — τα πακέτα των 4 και 6 τεμαχίων είναι συχνό δώρο για νέο σπίτι και γιορτές. Το πανί έρχεται προσεκτικά διπλωμένο, έτοιμο για δώρο.',
  ),
);

$is_cloud_faq = ( function_exists('noriks_is_type') && noriks_is_type('cloud') );
$cloud_faq = array(
  array(
    'questioon' => 'Τι γίνεται αν δεν μου ταιριάζει το μαξιλάρι;',
    'answer'    => 'Έχετε 60 νύχτες να το δοκιμάσετε. Αν δεν μείνετε ικανοποιημένοι, γράψτε στην υποστήριξή μας και επιστρέφουμε ολόκληρο το ποσό — χωρίς όρους και χωρίς χαρτιά.',
  ),
  array(
    'questioon' => 'Πώς χρησιμοποιείται σωστά;',
    'answer'    => 'Ξαπλώστε στο πλάι, βάλτε το μαξιλάρι ανάμεσα στα γόνατα και σφίξτε τον ιμάντα γύρω από το πάνω πόδι. Γοφοί, λεκάνη και σπονδυλική στήλη πρέπει να είναι σε ευθεία. Ο ιμάντας βγαίνει και το μαξιλάρι μπορεί να μπει κάτω από τους αστραγάλους ή τον αυχένα.',
  ),
  array(
    'questioon' => 'Μένει πραγματικά στη θέση του όταν γυρίζω;',
    'answer'    => 'Ναι. Ο ρυθμιζόμενος ιμάντας με κουμπώματα περνά γύρω από το πόδι και κρατά το μαξιλάρι στο γόνατο, οπότε δεν φεύγει όπως ένα κοινό μαξιλάρι. Ο ιμάντας έχει δύο θέσεις σύσφιξης, ανάλογα με την περιφέρεια του ποδιού.',
  ),
  array(
    'questioon' => 'Από τι είναι φτιαγμένο;',
    'answer'    => 'Ο πυρήνας είναι από αφρό μνήμης ιατρικής ποιότητας με διατρήσεις που εξασφαλίζουν ροή αέρα. Το κάλυμμα είναι από αναπνέον ύφασμα, αφαιρείται και πλένεται. Ο αφρός είναι πιστοποιημένος κατά CertiPUR-EU.',
  ),
  array(
    'questioon' => 'Είναι πολύ σκληρό ή πολύ μαλακό;',
    'answer'    => 'Έχει μέτρια σκληρότητα — αρκετή για να κρατά την απόσταση των ποδιών όλη τη νύχτα, αλλά υπό πίεση προσαρμόζεται στο σχήμα του γόνατου. Δεν πλακώνει και επανέρχεται στο σχήμα του.',
  ),
  array(
    'questioon' => 'Πώς πλένεται;',
    'answer'    => 'Βγάλτε το κάλυμμα και πλύντε το στο πλυντήριο στους 40 °C, χωρίς μαλακτικό και χλωρίνη, στεγνώστε το στον αέρα. Τον αφρό μην τον βάζετε στο πλυντήριο — αν χρειαστεί σκουπίστε τον με υγρό πανί και αφήστε τον να στεγνώσει.',
  ),
  array(
    'questioon' => 'Πόσο χρειάζεται για να το συνηθίσω;',
    'answer'    => 'Οι περισσότεροι νιώθουν τη διαφορά από την πρώτη ή δεύτερη νύχτα. Αν έχετε συνηθίσει να κοιμάστε με τα γόνατα ενωμένα, οι πρώτες νύχτες μπορεί να φανούν ασυνήθιστες — το σώμα συνήθως προσαρμόζεται μέσα σε μία εβδομάδα.',
  ),
  array(
    'questioon' => 'Είναι κατάλληλο στην εγκυμοσύνη;',
    'answer'    => 'Ναι. Στην εγκυμοσύνη συνιστάται ο ύπνος στην αριστερή πλευρά και το μαξιλάρι ανάμεσα στα γόνατα ανακουφίζει γοφούς και μέση. Σε περίπτωση επιπλοκών συμβουλευτείτε τον γιατρό σας πριν τη χρήση.',
  ),
);

$is_hyd_faq = ( function_exists('noriks_is_type') && noriks_is_type('hyd') );
$hyd_faq = array(
  array(
    'questioon' => 'Τι είναι το νερό με υδρογόνο;',
    'answer'    => 'Είναι απλό πόσιμο νερό στο οποίο έχει διαλυθεί μοριακό υδρογόνο (H₂). Το υδρογόνο είναι το μικρότερο μόριο και οι έρευνες το συνδέουν με επιλεκτική αντιοξειδωτική δράση.',
  ),
  array(
    'questioon' => 'Πόσο διαρκεί ένας κύκλος;',
    'answer'    => 'Ο σύντομος κύκλος διαρκεί 3 λεπτά και δίνει περίπου 1.600 ppb υδρογόνου, ο μεγάλος 10 λεπτά και έως 3.000 ppb. Τον κύκλο τον επιλέγετε με ένα πάτημα.',
  ),
  array(
    'questioon' => 'Έρχεται το νερό σε επαφή με πλαστικό;',
    'answer'    => 'Όχι. Το μπουκάλι είναι από βοριοπυριτικό γυαλί με βάση από ανοξείδωτο ατσάλι, οπότε το νερό δεν έχει γεύση πλαστικού ούτε σωματίδια.',
  ),
  array(
    'questioon' => 'Τι νερό μπορώ να χρησιμοποιήσω;',
    'answer'    => 'Οποιοδήποτε πόσιμο νερό — της βρύσης, φιλτραρισμένο, εμφιαλωμένο ή αποσταγμένο. Χάρη στη μεμβράνη PEM/SPE η συσκευή δεν χρειάζεται μέταλλα.',
  ),
  array(
    'questioon' => 'Χρειάζεται αλλαγή φίλτρου;',
    'answer'    => 'Όχι. Η γεννήτρια έχει μόνιμο φίλτρο, οπότε δεν υπάρχουν αναλώσιμα ούτε επιπλέον κόστος.',
  ),
  array(
    'questioon' => 'Πώς φορτίζεται;',
    'answer'    => 'Με καλώδιο USB· η πλήρης φόρτιση διαρκεί 30 έως 60 λεπτά και αρκεί για πολλούς κύκλους. Μη φορτίζετε το μπουκάλι όσο έχει νερό.',
  ),
  array(
    'questioon' => 'Πότε να πιω το νερό;',
    'answer'    => 'Καλύτερα αμέσως μετά τον κύκλο, μέσα σε περίπου 30 λεπτά, γιατί η συγκέντρωση υδρογόνου μειώνεται με τον χρόνο.',
  ),
  array(
    'questioon' => 'Τι γίνεται αν δεν μείνω ικανοποιημένος;',
    'answer'    => 'Έχετε 30 ημέρες για επιστροφή χρημάτων. Επιπλέον, η συσκευή έχει 1 έτος εγγύηση.',
  ),
);

$is_snug = ( function_exists('noriks_is_type') && noriks_is_type('snug') );
$snug_faq = array(
  array(
    'questioon' => 'Ποιες είναι οι διαστάσεις του μαξιλαριού;',
    'answer'    => 'Ένα μέγεθος: <strong>105 cm μήκος και 30 cm πλάτος</strong>. Στηρίζει από τον ώμο ως τα γόνατα, αλλά δεν πιάνει όλο το κρεβάτι — γι\' αυτό κρατιέται εύκολα και γυρίζετε εύκολα μαζί του.',
  ),
  array(
    'questioon' => 'Θα πλακώσει με τον καιρό;',
    'answer'    => 'Όχι. Η γέμιση αποτελείται από χιλιάδες λεπτές ελαστικές ίνες που επανέρχονται στο σχήμα τους. Η στήριξη που νιώθετε την πρώτη νύχτα είναι ίδια και μετά από ενενήντα νύχτες.',
  ),
  array(
    'questioon' => 'Με τι είναι γεμισμένο;',
    'answer'    => 'Με γέμιση ινών υψηλής ελαστικότητας — μαλακή και ευχάριστη απ\' έξω, σφιχτή και υποστηρικτική από μέσα. Χωρίς αφρό μνήμης, που ζεσταίνεται.',
  ),
  array(
    'questioon' => 'Πώς πλένεται;',
    'answer'    => 'Το κάλυμμα βγαίνει και πλένεται στο πλυντήριο στους 40 °C. Το ίδιο το μαξιλάρι μην το βάζετε στο πλυντήριο — αν χρειαστεί, αερίστε το και αφήστε το να στεγνώσει στον αέρα.',
  ),
  array(
    'questioon' => 'Είναι κατάλληλο στην εγκυμοσύνη;',
    'answer'    => 'Ναι. Το σχήμα S στηρίζει την κοιλιά μπροστά και την πλάτη πίσω, ενώ η συνιστώμενη στάση στην εγκυμοσύνη είναι ο ύπνος στην αριστερή πλευρά. Σε περίπτωση επιπλοκών, συμβουλευτείτε τον γιατρό σας.',
  ),
  array(
    'questioon' => 'Πόσο χρειάζεται για να το συνηθίσω;',
    'answer'    => 'Οι περισσότεροι βρίσκουν τη θέση τους ως τη δεύτερη νύχτα. Το σχήμα S είναι διαφορετικό από ένα ίσιο μαξιλάρι, οπότε τις πρώτες νύχτες το σώμα μαθαίνει πού να ακουμπήσει.',
  ),
  array(
    'questioon' => 'Ποια χρώματα υπάρχουν;',
    'answer'    => 'Έξι χρώματα: μπλε, ροζ, γκρι, πράσινο, μοβ και σκούρο μπλε. Το χρώμα το επιλέγετε σε αυτή τη σελίδα, πριν το προσθέσετε στο καλάθι.',
  ),
  array(
    'questioon' => 'Μπορώ να το επιστρέψω;',
    'answer'    => 'Ναι, έχετε <strong>30 ημέρες</strong> για επιστροφή χρημάτων ή αλλαγή. Αρκεί ένα e-mail, χωρίς φόρμες.',
  ),
);

$is_kompwom = ( function_exists('noriks_is_type') && noriks_is_type('kompwom') );
$kompwom_faq = array(
  array(
    'questioon' => 'Πώς διαλέγω μέγεθος;',
    'answer'    => 'Από την περίμετρο στήθους — αυτή καθορίζει πώς κάθεται η μπλούζα στο στήθος και στους ώμους. Αν είστε ανάμεσα σε δύο μεγέθη, πάρτε το <strong>μεγαλύτερο</strong>. Διαθέσιμα από S έως 3XL.',
  ),
  array(
    'questioon' => 'Φαίνεται κάτω από τα ρούχα;',
    'answer'    => 'Όχι. Το πλεκτό είναι χωρίς ραφές, λεπτό και ματ, οπότε εξαφανίζεται κάτω από πουκάμισο, σακάκι ή εφαρμοστό φόρεμα. Δεν έχει άκρη που να χαράζει.',
  ),
  array(
    'questioon' => 'Τυλίγεται μέσα στη μέρα;',
    'answer'    => 'Όχι. Η συμπίεση κατανέμεται σε πλάτος αντί να πιέζει σε ένα σημείο, οπότε η μπλούζα μένει στη θέση της ακόμα και μετά από ολόκληρη μέρα.',
  ),
  array(
    'questioon' => 'Οι γραμμές 3D είναι τυπωμένες;',
    'answer'    => 'Όχι. Η πλέξη είναι <strong>υφασμένη μέσα στο ίδιο το ύφασμα</strong>, οπότε τίποτα δεν σκάει και τίποτα δεν ξεφλουδίζει με τον καιρό, όσες φορές κι αν την πλύνετε.',
  ),
  array(
    'questioon' => 'Πόσο σφίγγει;',
    'answer'    => 'Σταθερά, αλλά ποτέ στενά. Πρέπει να αναπνέετε και να τρώτε κανονικά, χωρίς να σκέφτεστε τη μπλούζα. Αν το σημάδι στο δέρμα φαίνεται είκοσι λεπτά αφού τη βγάλετε, το μέγεθος είναι μικρό.',
  ),
  array(
    'questioon' => 'Πώς πλένεται;',
    'answer'    => 'Στο πλυντήριο στους <strong>30 °C</strong>. Χωρίς λευκαντικό, χωρίς σίδερο και χωρίς στεγνωτήριο — αφήστε την να στεγνώσει στον αέρα.',
  ),
  array(
    'questioon' => 'Ποια χρώματα υπάρχουν;',
    'answer'    => 'Τρία χρώματα: μαύρο, σκούρο γκρι και ροζ. Το χρώμα και το μέγεθος τα επιλέγετε σε αυτή τη σελίδα, πριν το προσθέσετε στο καλάθι.',
  ),
  array(
    'questioon' => 'Μπορώ να την επιστρέψω;',
    'answer'    => 'Ναι, έχετε <strong>30 ημέρες</strong> για επιστροφή χρημάτων ή αλλαγή μεγέθους. Αρκεί ένα e-mail, χωρίς φόρμες.',
  ),
);

$is_slim = ( function_exists('noriks_is_type') && noriks_is_type('slim') );
$slim_faq = array(
  array('questioon' => 'Πώς επιλέγω μέγεθος;',
    'answer'    => 'Μετρήστε την <strong>περιφέρεια της μέσης</strong> στο πιο στενό σημείο του κορμού, λίγο πάνω από τον αφαλό, και συγκρίνετε με τον πίνακα μεγεθών (XS έως 5XL). Αν είστε ανάμεσα σε δύο μεγέθη, πάρτε το <strong>μεγαλύτερο</strong>.'),
  array('questioon' => 'Τυλίγεται προς τα κάτω;',
    'answer'    => 'Όχι. Η φαρδιά χιαστί ζώνη περνά γύρω από όλη τη μέση — μπροστά, στο πλάι και πίσω — έτσι η πίεση κατανέμεται αντί να σφίγγει σε μία γραμμή. Το σλιπ μένει στη θέση του και όταν κάθεστε.'),
  array('questioon' => 'Φαίνεται κάτω από τα ρούχα;',
    'answer'    => 'Όχι. Η πλέξη είναι λεπτή και λεία, χωρίς χοντρές ραφές, οπότε εξαφανίζεται κάτω από εφαρμοστό φόρεμα, τζιν και κολάν.'),
  array('questioon' => 'Το φοράω αντί για εσώρουχο ή από πάνω;',
    'answer'    => 'Όπως σας βολεύει. Οι περισσότερες το φορούν σκέτο, σαν κανονικό εσώρουχο, αλλά μπορείτε να το φορέσετε και πάνω από λεπτό εσώρουχο.'),
  array('questioon' => 'Μπορώ να το φοράω μετά τη γέννα;',
    'answer'    => 'Πολλές μαμάδες το φορούν μετά τη γέννα γιατί είναι απαλό και αναπνέει. Μετά από καισαρική ή αν δεν είστε σίγουρη, συμβουλευτείτε τον γιατρό σας πριν το φορέσετε.'),
  array('questioon' => 'Πόσο σφιχτά συγκρατεί;',
    'answer'    => 'Σταθερά, αλλά όχι στενά. Πρέπει να αναπνέετε και να κάθεστε κανονικά. Αν σας ενοχλεί κάπου ή αφήνει βαθύ σημάδι, πάρτε μεγαλύτερο μέγεθος.'),
  array('questioon' => 'Πώς πλένεται;',
    'answer'    => 'Στο χέρι ή στο πλυντήριο στους <strong>30 °C</strong> σε σακουλάκι πλυσίματος. Χωρίς χλωρίνη, σιδέρωμα και στεγνωτήριο — στεγνώστε στον αέρα.'),
  array('questioon' => 'Ποια χρώματα υπάρχουν;',
    'answer'    => 'Έξι χρώματα: μαύρο, χρώμα δέρματος, σκούρο μπλε, λιλά, φούξια και δαμασκηνί. Το χρώμα και το μέγεθος τα επιλέγετε σε αυτή τη σελίδα πριν την προσθήκη στο καλάθι.'),
  array('questioon' => 'Μπορώ να το επιστρέψω;',
    'answer'    => 'Ναι, έχετε <strong>30 ημέρες</strong> για επιστροφή χρημάτων ή αλλαγή μεγέθους. Αρκεί ένα e-mail, χωρίς φόρμες.'),
);

$is_p6_tank = ( function_exists('noriks_is_type') && noriks_is_type('tank') );
$p6_tank_faq = array(
  array('questioon' => 'Ποια είναι τα πλεονεκτήματα ενός τοπ με ενσωματωμένο σουτιέν;',
    'answer'    => 'Το τοπ έχει ενσωματωμένο σουτιέν, οπότε δεν χρειάζεστε πια σουτιέν με μπανέλα. Είναι απαλό, αναπνέει και λειαίνει την πλάτη χωρίς ορατές γραμμές σουτιέν – τόσο άνετο που ξεχνάτε ότι το φοράτε.'),
  array('questioon' => 'Θα με στηρίζει πραγματικά το ενσωματωμένο σουτιέν;',
    'answer'    => 'Ναι. Το ενσωματωμένο σουτιέν είναι φτιαγμένο για πραγματική στήριξη όλη μέρα – δεν είναι απλώς ένα λεπτό λάστιχο. Μένει στη θέση του, ανασηκώνει και κρατά χωρίς να τρυπάει και να κόβει.'),
  array('questioon' => 'Ποιο μέγεθος χρειάζομαι;',
    'answer'    => 'Επιλέξτε μέγεθος με βάση την περιφέρεια στήθους: S 84 – 89 cm, M 89 – 97 cm, L 97 – 104 cm, XL 104 – 112 cm, 2XL 112 – 119 cm, 3XL 119 – 127 cm. Αν είστε ανάμεσα σε δύο μεγέθη, για πιο χαλαρή εφαρμογή πάρτε το μεγαλύτερο και για πιο σφιχτή στήριξη το μικρότερο.'),
  array('questioon' => 'Οι ενισχύσεις είναι ραμμένες ή μετακινούνται;',
    'answer'    => 'Οι ενισχύσεις είναι ραμμένες και δεν γλιστράνε – ούτε κατά τη διάρκεια της ημέρας ούτε μετά το πλύσιμο.'),
  array('questioon' => 'Πώς πλένεται;',
    'answer'    => 'Πλύνετέ το στο πλυντήριο με κρύο νερό, σε πρόγραμμα για ευαίσθητα, και στεγνώστε το απλωμένο σε επίπεδη επιφάνεια ή κρεμασμένο. Αποφύγετε το στεγνωτήριο, ώστε το ύφασμα και το ενσωματωμένο σουτιέν να διαρκέσουν περισσότερο.'),
  array('questioon' => 'Ποια χρώματα υπάρχουν;',
    'answer'    => 'Μπεζ, μαύρο και λευκό, σε μεγέθη από S έως 3XL.'),
  array('questioon' => 'Κι αν δεν μου κάνει;',
    'answer'    => 'Έχετε 30 ημέρες για επιστροφή χρημάτων ή αλλαγή μεγέθους. Η αποστολή είναι δωρεάν για παραγγελίες άνω των 70 € και πληρώνετε με αντικαταβολή – μόνο όταν φτάσει το δέμα.'),
);

$is_p6_utilitypants = ( function_exists('noriks_is_type') && noriks_is_type('utilitypants') );
$p6_utilitypants_faq = array(
  array('questioon' => 'Ποιο μέγεθος να παραγγείλω;',
    'answer'    => 'Η γραμμή είναι <strong>κανονική έως στενή</strong>. Αν είστε ανάμεσα σε δύο μεγέθη, <strong>συνιστούμε να παραγγείλετε το μεγαλύτερο</strong>. Πριν από την αγορά δείτε τον πίνακα μεγεθών: μεγέθη από S (μέση 78–82 cm) έως 3XL (μέση 102–107 cm).'),
  array('questioon' => 'Είναι το παντελόνι πραγματικά αδιάβροχο;',
    'answer'    => 'Ναι. Το ενισχυμένο <strong>softshell</strong> δεν απορροφά νερό όπως τα παραδοσιακά παντελόνια εργασίας από καραβόπανο ή τζιν — το νερό απλώς κυλάει πάνω στο ύφασμα, οπότε μένετε <strong>στεγνοί και άνετοι όλη μέρα</strong>, και στη βροχή και όταν γονατίζετε σε βρεγμένο έδαφος.'),
  array('questioon' => 'Πόσες τσέπες έχει;',
    'answer'    => '<strong>10 λειτουργικές τσέπες:</strong> 2 βαθιές πάνω μπροστινές, 2 ασφαλείς πλαϊνές στους μηρούς με φερμουάρ, 2 τσέπες με βέλκρο για το μέτρο, 2 πίσω και 2 τσέπες για κατσαβίδι ή ψαλίδι. Επιπλέον έχει και <strong>γάντζο εργαλείων</strong> στη θηλιά της ζώνης.'),
  array('questioon' => 'Είναι άνετο για ολόκληρη την εργάσιμη μέρα;',
    'answer'    => 'Είναι. Το ύφασμα <strong>τεντώνει προς 4 κατευθύνσεις</strong> και κινείται μαζί σας, ενώ η διαπνέουσα στρώση που απομακρύνει την υγρασία δεν αφήνει τον ιδρώτα να συγκρατείται — ακόμα και σε 12ωρες εργάσιμες μέρες. Είναι ελαφρύ, και άνετο και στα γόνατα.'),
  array('questioon' => 'Είναι αρκετά ανθεκτικό για το εργοτάξιο;',
    'answer'    => 'Ναι. Είναι σχεδιασμένο ειδικά για μάστορες και για όσους εργάζονται σε εξωτερικούς χώρους: έχει <strong>ενισχυμένα σημεία καταπόνησης</strong>, <strong>διπλά γόνατα</strong> και <strong>ύφασμα rip-stop ανθεκτικό στο σκίσιμο</strong>. Η εξωτερική στρώση Power-shell είναι εύκαμπτη και γερή και αποτρέπει τα ορατά σημάδια φθοράς.'),
  array('questioon' => 'Μπορώ να το φοράω όλο τον χρόνο;',
    'answer'    => 'Μπορείτε. Το NORIKS UtilityPants είναι φτιαγμένο <strong>και για τις 4 εποχές</strong>: τα κρύα πρωινά σας κρατά ζεστούς, και κατά τη διάρκεια της ημέρας δεν ζεσταίνει υπερβολικά χάρη στη διαπνέουσα στρώση που απομακρύνει την υγρασία.'),
  array('questioon' => 'Σε ποια χρώματα και μήκη διατίθεται;',
    'answer'    => 'Διατίθεται σε <strong>2 χρώματα: γκρι και μαύρο</strong>. Κυκλοφορεί σε ένα μήκος· το εσωτερικό μήκος ποδιού αυξάνεται με το μέγεθος — από 76,2 cm (S) έως 80,2 cm (3XL).'),
  array('questioon' => 'Μέχρι πότε μπορώ να επιστρέψω το προϊόν;',
    'answer'    => 'Έχετε <strong>δικαίωμα επιστροφής εντός 30 ημερών</strong> από την παραλαβή της παραγγελίας, εφόσον το προϊόν είναι στην αρχική του συσκευασία και σε κατάσταση καινούργιου. Χρειάζεστε άλλο μέγεθος; Επικοινωνήστε μαζί μας και θα σας βοηθήσουμε με την αλλαγή.'),
  array('questioon' => 'Πόσο κοστίζει η αποστολή;',
    'answer'    => '<strong>Δωρεάν αποστολή για παραγγελίες άνω των 70 €.</strong> Η πληρωμή γίνεται και με αντικαταβολή.'),
);

$is_p6_puretitan = ( function_exists('noriks_is_type') && noriks_is_type('puretitan') );
$p6_puretitan_faq = array(
  array('questioon' => 'Κολλάει το φαγητό στο τηγάνι;',
    'answer'    => 'Όχι, και αυτή ακριβώς είναι η διαφορά του καθαρού τιτανίου. Σε αντίθεση με το κοινό ανοξείδωτο τηγάνι, δεν χρειάζεστε ιδιαίτερα κόλπα ούτε πολύωρη προθέρμανση – μαγειρεύετε κανονικά. Η σφυρήλατη επιφάνεια από καθαρό τιτάνιο από τη φύση της δεν προσκολλάται εύκολα στο φαγητό, χωρίς καμία χημική επίστρωση.'),
  array('questioon' => 'Γιατί τιτάνιο και όχι ένα κλασικό τηγάνι με επίστρωση;',
    'answer'    => 'Η επίστρωση του κλασικού τηγανιού φθείρεται και ξεφλουδίζει με τον καιρό, οπότε πρέπει να αλλάζετε τηγάνι κάθε λίγα χρόνια. Το τηγάνι από καθαρό τιτάνιο δεν έχει επίστρωση – ούτε PFAS, ούτε PTFE, ούτε PFOA – άρα δεν υπάρχει τίποτα να φθαρεί ή να ξεφλουδίσει.'),
  array('questioon' => 'Είναι κατάλληλο για την εστία μου;',
    'answer'    => 'Ναι – για όλες τις εστίες: επαγωγική, αερίου, ηλεκτρική και κεραμική. Ο πάτος είναι από φερριτικό ανοξείδωτο ατσάλι, οπότε λειτουργεί και στην επαγωγή, ενώ το τηγάνι μπαίνει και στον φούρνο έως 260 °C.'),
  array('questioon' => 'Μπορώ να χρησιμοποιώ μεταλλικά σκεύη;',
    'answer'    => 'Ναι. Μπορείτε να χρησιμοποιείτε μεταλλικές σπάτουλες, σύρματα και λαβίδες – το τηγάνι δεν έχει επίστρωση που να γρατζουνιστεί ή να ξεφλουδίσει.'),
  array('questioon' => 'Πώς καθαρίζεται;',
    'answer'    => 'Αρκούν ζεστό νερό, λίγο υγρό πιάτων και ένα πέρασμα με το σφουγγάρι. Αφού τίποτα δεν κολλάει και δεν καίγεται, το καθάρισμα διαρκεί λίγα δευτερόλεπτα. Το τηγάνι είναι κατάλληλο και για πλυντήριο πιάτων.'),
  array('questioon' => 'Ποιο μέγεθος να επιλέξω;',
    'answer'    => '26 cm – για 1–2 άτομα (3 αυγά), αυγά, λαχανικά και ψάρι. 28 cm – η πιο ευέλικτη επιλογή για 2–3 άτομα (5 αυγά). 30 cm – για οικογένεια και μεγαλύτερα γεύματα (8 αυγά), μπριζόλες και ολόκληρα πιάτα.'),
  array('questioon' => 'Ζεσταίνεται η λαβή;',
    'answer'    => 'Όχι. Η λαβή είναι φτιαγμένη έτσι ώστε να μην υπερθερμαίνεται ούτε μετά από πολύωρο μαγείρεμα. Επίσης, η λαβή αφαιρείται – τότε τα τηγάνια μπαίνουν τέλεια το ένα μέσα στο άλλο.'),
  array('questioon' => 'Μπορώ να το επιστρέψω;',
    'answer'    => 'Ναι. Έχετε 30 ημέρες για επιστροφή χρημάτων. Η αποστολή είναι δωρεάν για παραγγελίες άνω των 70 € και πληρώνετε με αντικαταβολή όταν φτάσει το δέμα.'),
);

$is_p6_gordura = ( function_exists('noriks_is_type') && noriks_is_type('gordura') );
$p6_gordura_faq = array(
  array('questioon' => 'Τι είναι το NORIKS ShapeBody;',
    'answer'    => 'Το NORIKS ShapeBody είναι ένα ολόσωμο κορμάκι διαμόρφωσης σιλουέτας, από τις τιράντες ως τα κοντά μπατζάκια. Φοριέται ως πρώτη στρώση, απευθείας στο δέρμα, κάτω από φόρεμα, φούστα ή παντελόνι.'),
  array('questioon' => 'Μπορώ να φοράω το δικό μου σουτιέν με το κορμάκι;',
    'answer'    => 'Ναι. Το πάνω μέρος είναι ανοιχτό και τελειώνει ακριβώς κάτω από το στήθος, οπότε φοράτε το σουτιέν που ήδη έχετε — κλασικό, στράπλες ή αθλητικό. Μπορείτε να το φορέσετε πριν ή μετά το κορμάκι.'),
  array('questioon' => 'Πώς φοριέται και πώς κουμπώνει το κορμάκι;',
    'answer'    => 'Μπροστά έχει μια πατιλέτα με σειρά από κόπιτσες, από τη γραμμή κάτω από το στήθος ως το κάτω μέρος της κοιλιάς. Ξεκουμπώστε τις κόπιτσες, βάλτε τα πόδια στα μπατζάκια, ανεβάστε το κορμάκι πάνω από τους γοφούς, περάστε τις τιράντες στους ώμους και κουμπώστε τις κόπιτσες από κάτω προς τα πάνω. Έτσι το φοράτε και το βγάζετε μόνη σας, χωρίς βοήθεια.'),
  array('questioon' => 'Πώς είναι οι τιράντες και τα μπατζάκια;',
    'answer'    => 'Οι τιράντες είναι φαρδιές και από το ίδιο ύφασμα με το κορμάκι, οπότε δεν κόβουν τους ώμους όπως τα λεπτά κορδόνια. Τα κοντά μπατζάκια φτάνουν ως τη μέση του μηρού και έχουν δαντελένιο τελείωμα στο χρώμα του κορμακιού.'),
  array('questioon' => 'Φαίνεται το κορμάκι κάτω από τα ρούχα;',
    'answer'    => 'Το κορμάκι έχει λεία γραμμή, το πάνω τελείωμα είναι ίσιο και περνά κάτω από το στήθος, ενώ τα μπατζάκια τελειώνουν σε δαντέλα αντί για χοντρό στρίφωμα. Για ανοιχτόχρωμα ρούχα επιλέξτε μπεζ και για σκούρα μαύρο.'),
  array('questioon' => 'Σε ποια χρώματα διατίθεται;',
    'answer'    => 'Το NORIKS ShapeBody διατίθεται σε δύο χρώματα: <strong>μπεζ</strong> και <strong>μαύρο</strong>. Και τα δύο έχουν την ίδια γραμμή, τις ίδιες κόπιτσες μπροστά και το ίδιο δαντελένιο τελείωμα στα μπατζάκια.'),
  array('questioon' => 'Ποια μεγέθη υπάρχουν;',
    'answer'    => 'Διατίθεται σε έξι μεγέθη: <strong>S, M, L, XL, 2XL και 3XL</strong>. Το κορμάκι είναι κομμένο ώστε να εφαρμόζει στο σώμα, και τις κόπιτσες μπροστά πρέπει να μπορείτε να τις κλείνετε χωρίς ζόρι. Αν είστε ανάμεσα σε δύο μεγέθη, επικοινωνήστε μαζί μας πριν την παραγγελία.'),
  array('questioon' => 'Κι αν δεν μου κάνει το μέγεθος;',
    'answer'    => 'Έχετε <strong>30 ημέρες για επιστροφή</strong>. Η αποστολή είναι δωρεάν άνω των 70 € και πληρώνετε με αντικαταβολή — μόνο όταν φτάσει το δέμα σας.'),
);

$is_p6_grandpa = ( function_exists('noriks_is_type') && noriks_is_type('grandpa') );
$p6_grandpa_faq = array(
  array('questioon' => 'Χωράει η μάσκα κάτω από κράνος και γυαλιά σκι;',
    'answer'    => 'Ναι. Το ύφασμα είναι λεπτό και ελαστικό προς 4 κατευθύνσεις, οπότε εφαρμόζει επίπεδα κάτω από κάθε κράνος σκι και πίσω από οποιαδήποτε γυαλιά, χωρίς ζάρες.'),
  array('questioon' => 'Είναι πραγματικά ζεστή ή είναι απλώς ένα αστείο;',
    'answer'    => 'Είναι πολύ ζεστή. Έχει επένδυση φλις, δεν την περνάει ο αέρας και καλύπτει κεφάλι, πρόσωπο και λαιμό. Πρώτα είναι αληθινή μπαλακλάβα σκι και μετά αστείο.'),
  array('questioon' => 'Θα θολώσουν τα γυαλιά μου;',
    'answer'    => 'Όχι. Το ύφασμα αναπνέει και απομακρύνει την υγρασία, οπότε η ανάσα σας βγαίνει προς τα έξω αντί να ανεβαίνει στα γυαλιά.'),
  array('questioon' => 'Μπορώ να την πλύνω;',
    'answer'    => 'Ναι. Το πρόσωπο είναι τυπωμένο με τεχνική sublimation μέσα στο ύφασμα, όχι πάνω στην επιφάνειά του, γι’ αυτό δεν σκάει και δεν ξεφλουδίζει. Πλύνετέ τη στο πλυντήριο σε κρύο πρόγραμμα.'),
  array('questioon' => 'Τι μέγεθος χρειάζομαι;',
    'answer'    => 'Η μάσκα έχει ένα μέγεθος και είναι ελαστική προς 4 κατευθύνσεις – ταιριάζει σε κεφάλια ενηλίκων από S έως XL και καλύπτει και τον λαιμό.'),
  array('questioon' => 'Ποια πρόσωπα υπάρχουν;',
    'answer'    => 'Τρία απίστευτα ρεαλιστικά πρόσωπα: Παππούς Gordon, Μουστακαλής Manny και Φαφούτης Gary. Το πρόσωπο το επιλέγετε από το μενού πάνω από το κουμπί παραγγελίας.'),
  array('questioon' => 'Τι γίνεται αν δεν μου κάνει;',
    'answer'    => 'Έχετε 30 ημέρες για επιστροφή χρημάτων. Η αποστολή είναι δωρεάν για παραγγελίες άνω των 70 € και πληρώνετε με αντικαταβολή – μόνο όταν φτάσει το δέμα.'),
);

$is_p6_straw = ( function_exists('noriks_is_type') && noriks_is_type('straw') );
$p6_straw_faq = array(
  array('questioon' => 'Μπορώ να το χρησιμοποιώ κάθε μέρα ή μόνο σε έκτακτη ανάγκη;',
    'answer'    => 'Και τα δύο. Είναι φτιαγμένο για να μένει χρόνια στο συρτάρι και να δουλέψει τη μέρα που θα το χρειαστείτε, αλλά μπορείτε να το χρησιμοποιείτε και στο κάμπινγκ, στην πεζοπορία ή ως εφεδρεία. Αφαιρεί βακτήρια, πρωτόζωα και μικροπλαστικά, επομένως δεν υποκαθιστά το επεξεργασμένο νερό της βρύσης τις κανονικές μέρες.'),
  array('questioon' => 'Αφαιρεί ιούς, χημικά ή βαρέα μέταλλα;',
    'answer'    => 'Όχι. Κανένα καλαμάκι με κοίλες ίνες δεν τα αφαιρεί. Για τους ιούς συνδυάστε το με ταμπλέτες καθαρισμού νερού ή UV, και για τα χημικά με φίλτρο άνθρακα ή αντίστροφη όσμωση.'),
  array('questioon' => 'Πόσο νερό μπορεί να φιλτράρει;',
    'answer'    => 'Ένα καλαμάκι φιλτράρει έως 6.800 λίτρα – δηλαδή περίπου 3,8 λίτρα την ημέρα για πέντε χρόνια.'),
  array('questioon' => 'Τι περιέχει το πακέτο;',
    'answer'    => 'Το καλαμάκι-φίλτρο και το σετ φιλτραρίσματος: ασκός νερού, σωληνάκι και σύριγγα έκπλυσης.'),
  array('questioon' => 'Πώς χρησιμοποιείται το σετ;',
    'answer'    => 'Γεμίστε τον ασκό με νερό, βιδώστε το καλαμάκι και κρεμάστε τον. Συνδέστε το σωληνάκι στο επιστόμιο και κατευθύνετέ το σε μια κατσαρόλα ή ένα μπουκάλι – το καθαρό νερό τρέχει μόνο του. Όταν η ροή πέσει, ξεπλύνετε το φίλτρο μέσα από το επιστόμιο με τη σύριγγα και καθαρό νερό.'),
  array('questioon' => 'Έχει ημερομηνία λήξης;',
    'answer'    => 'Όχι, εφόσον φυλάσσεται στεγνό και προστατευμένο από τον παγετό. Λειτουργεί χωρίς μπαταρίες και χημικά, εντελώς μηχανικά.'),
  array('questioon' => 'Ταιριάζει σε μπουκάλι;',
    'answer'    => 'Ναι, το βιδωτό καπάκι ταιριάζει στα περισσότερα κοινά πλαστικά μπουκάλια.'),
  array('questioon' => 'Τι γίνεται αν δεν μείνω ικανοποιημένος;',
    'answer'    => 'Έχετε 30 ημέρες για επιστροφή χρημάτων. Η αποστολή είναι δωρεάν άνω των 70 € και πληρώνετε με αντικαταβολή.'),
);

$is_p6_leash = ( function_exists('noriks_is_type') && noriks_is_type('leash') );
$p6_leash_faq = array(
  array('questioon' => 'Μπορεί ένας κλέφτης απλώς να κόψει το καλώδιο;',
    'answer'    => 'Το καλώδιο έχει ατσάλινο πυρήνα, όχι ύφασμα ή πλαστικό. Μια γρήγορη κίνηση ή ένα κόψιμο δεν φέρνει αποτέλεσμα – οι κλέφτες συνήθως τα παρατάνε μόλις νιώσουν αντίσταση.'),
  array('questioon' => 'Μπορώ ακόμα να φορτίζω το κινητό;',
    'answer'    => 'Η ασύρματη φόρτιση και η φόρτιση MagSafe λειτουργούν με την πλακέτα τοποθετημένη. Για φόρτιση με καλώδιο βγάζετε την πλακέτα σε λίγα δευτερόλεπτα – χωρίς κόλλα και χωρίς σημάδια.'),
  array('questioon' => 'Ταιριάζει στο κινητό και στη θήκη μου;',
    'answer'    => 'Ναι. Η λεπτή πλακέτα χωράει ανάμεσα σε οποιοδήποτε κινητό και θήκη, iPhone ή Android, ακόμα και με χοντρές προστατευτικές θήκες. Αν η θήκη σας κουμπώνει στο κινητό, το λουράκι λειτουργεί.'),
  array('questioon' => 'Μπορεί το καραμπίνερ να ανοίξει κατά λάθος;',
    'answer'    => 'Όχι. Το καραμπίνερ κλείνει με βίδωμα, οπότε δεν μπορεί να ανοίξει στον συνωστισμό, στην πίστα ή σε συναυλία. Ανοίγει μόνο όταν το ξεβιδώσετε.'),
  array('questioon' => 'Πόσο μακρύ είναι το καλώδιο;',
    'answer'    => 'Το ατσάλινο καλώδιο τεντώνει έως 60 cm, περίπου το πλήρες μήκος του χεριού, και μαζεύεται μόνο του.'),
  array('questioon' => 'Μπορώ να βγάλω το κινητό όποτε θέλω;',
    'answer'    => 'Ναι. Ξεκουμπώνετε με μία κίνηση το γαντζάκι από την πλακέτα, και όταν βγαίνετε έξω το κουμπώνετε ξανά.'),
  array('questioon' => 'Πόσο διαρκεί η παράδοση;',
    'answer'    => 'Στέλνουμε γρήγορα τις παραγγελίες και η αποστολή είναι δωρεάν για παραγγελίες άνω των 70 €. Πληρώνετε με αντικαταβολή, όταν φτάσει το δέμα.'),
  array('questioon' => 'Κι αν δεν μου ταιριάζει;',
    'answer'    => 'Έχετε 30 ημέρες για επιστροφή χρημάτων – χωρίς ταλαιπωρία και χωρίς ερωτήσεις.'),
);

$is_p6_kneesleeve = ( function_exists('noriks_is_type') && noriks_is_type('kneesleeve') );
$p6_kneesleeve_faq = array(
  array('questioon' => 'Σε τι χρησιμεύουν οι επιγονατίδες συμπίεσης;',
    'answer'    => 'Οι επιγονατίδες είναι φτιαγμένες για να κινείστε με μεγαλύτερη αυτοπεποίθηση. Προσφέρουν επιπλέον στήριξη στην άρθρωση κατά την άθληση ή μετά από έντονη προσπάθεια, ακολουθούν τις κινήσεις σας και δίνουν αίσθηση μεγαλύτερης σταθερότητας και άνεσης.'),
  array('questioon' => 'Πώς χρησιμοποιούνται;',
    'answer'    => 'Φορέστε τες ως συμπλήρωμα στην άθληση – για επιπλέον στήριξη στην προπόνηση ή σε πιο παρατεταμένη προσπάθεια. Δεν χρειάζεται να τις φοράτε συνέχεια: βάλτε τες όταν θέλετε περισσότερη στήριξη και άνεση.'),
  array('questioon' => 'Οι μετρήσεις μου είναι ανάμεσα σε δύο μεγέθη. Ποιο να επιλέξω;',
    'answer'    => 'Συνιστούμε το μικρότερο μέγεθος – έτσι οι επιγονατίδες θα εφαρμόζουν καλύτερα. Επιλέξτε μέγεθος με βάση την περιφέρεια του μηρού στο πιο φαρδύ σημείο (S 35–45 cm, M 46–50 cm, L 51–57 cm, XL 58–63 cm, 2XL 64–69 cm, 3XL 70–75 cm).'),
  array('questioon' => 'Μπορώ να τις φοράω κάτω από παντελόνι ή τζιν;',
    'answer'    => 'Ναι, κάτω από πιο φαρδιά, άνετα παντελόνια ή τζιν. Κάθε επιγονατίδα έχει πάχος μόλις 2 mm.'),
  array('questioon' => 'Τι περιέχει η συσκευασία;',
    'answer'    => 'Ένα ζευγάρι επιγονατίδες – για το αριστερό και το δεξί πόδι. Για ομοιόμορφη στήριξη συνιστούμε να φοριούνται σε ζευγάρι.'),
  array('questioon' => 'Πώς τις φροντίζω;',
    'answer'    => 'Συνιστούμε πλύσιμο στο χέρι με κρύο νερό, αλλά μπορείτε να τις πλένετε και στο πλυντήριο. Στεγνώστε τες απλωμένες σε επίπεδη επιφάνεια, στον αέρα, για να διατηρήσουν την ελαστικότητά τους. Μην τις σιδερώνετε, μη χρησιμοποιείτε λευκαντικό, μην κάνετε στεγνό καθάρισμα.'),
  array('questioon' => 'Ποια χρώματα υπάρχουν;',
    'answer'    => 'Μαύρο σε μεγέθη από S έως 3XL και λευκό από S έως XL.'),
  array('questioon' => 'Μπορώ να τις επιστρέψω;',
    'answer'    => 'Ναι. Έχετε 30 ημέρες για επιστροφή χρημάτων. Η αποστολή είναι δωρεάν για παραγγελίες άνω των 70 € και πληρώνετε με αντικαταβολή όταν φτάσει το δέμα.'),
);

$is_shapeshorts = ( function_exists('noriks_is_type') && noriks_is_type('shapeshorts') );
$shapeshorts_faq = array(
  array('questioon' => 'Σε τι διαφέρει από τα συνηθισμένα εσώρουχα σμίλευσης;',
    'answer'    => 'Είναι κομμένο για ανδρικό σώμα: η συμπίεση στοχεύει τη μέση και την κοιλιά, το κόψιμο ανασηκώνει τους γλουτούς και στηρίζει τους μηρούς, ενώ η ψηλή μέση με ενισχύσεις δεν διπλώνει και δεν τυλίγεται.'),
  array('questioon' => 'Είναι άνετο όλη μέρα;',
    'answer'    => 'Ναι. Το ύφασμα αναπνέει, έτσι δεν ζεσταίνεστε ούτε τις ζεστές μέρες, και η συμπίεση είναι σταθερή αλλά απαλή – μπορείτε να το φοράτε όλη μέρα χωρίς τρίψιμο.'),
  array('questioon' => 'Φαίνεται κάτω από τα ρούχα;',
    'answer'    => 'Όχι. Το σορτς είναι χωρίς ραφές και μένει στη θέση του – φορέστε το κάτω από τζιν, παντελόνι γραφείου ή κοστούμι.'),
  array('questioon' => 'Πώς διαλέγω μέγεθος;',
    'answer'    => 'Μετρήστε την περίμετρο της μέσης και διαλέξτε μέγεθος σύμφωνα με τον πίνακα: S 64–76 cm, M 77–83 cm, L 84–90 cm, XL 91–101 cm, 2XL 102–112 cm, 3XL 113–127 cm, 4XL 128–140 cm. Αν είστε ανάμεσα σε δύο μεγέθη, πάρτε το μεγαλύτερο.'),
  array('questioon' => 'Έχει άνοιγμα μπροστά;',
    'answer'    => 'Ναι, το σορτς έχει άνοιγμα μπροστά, έτσι δεν χρειάζεται να το βγάλετε για την τουαλέτα.'),
  array('questioon' => 'Πώς το φροντίζω;',
    'answer'    => 'Πλύνετε στο πλυντήριο με κρύο νερό και στεγνώστε στον αέρα. Μη χρησιμοποιείτε χλωρίνη ή μαλακτικό, ώστε το σορτς να διατηρεί την ελαστικότητα και τη συμπίεση.'),
  array('questioon' => 'Ποια χρώματα υπάρχουν;',
    'answer'    => 'Το σορτς διατίθεται σε μαύρο χρώμα.'),
  array('questioon' => 'Μπορώ να το επιστρέψω αν δεν μου κάνει;',
    'answer'    => 'Ναι. Έχετε 30 ημέρες για επιστροφή χρημάτων. Η αποστολή είναι δωρεάν για παραγγελίες άνω των 70 € και πληρώνετε με αντικαταβολή όταν φτάσει το δέμα.'),
);

$is_shiftclog = ( function_exists('noriks_is_type') && noriks_is_type('shiftclog') );
$shiftclog_faq = array(
  array('questioon' => 'Για ποιους είναι τα σαμπό NORIKS ShiftClog;',
    'answer'    => 'Για όλους όσοι είναι όλη μέρα στο πόδι – νοσηλευτές, φροντιστές, μάγειρες, σερβιτόρους, πωλητές – αλλά και για το σπίτι, τον κήπο και τη βόλτα. Τα σαμπό είναι unisex.'),
  array('questioon' => 'Ποιο μέγεθος να επιλέξω;',
    'answer'    => 'Με βάση το νούμερο παπουτσιών σας (EU): νούμερα 36 έως 46. Είστε ανάμεσα σε δύο μεγέθη; Επιλέξτε το μεγαλύτερο.'),
  array('questioon' => 'Είναι άνετα για μεγάλες βάρδιες;',
    'answer'    => 'Ναι. Η χοντρή, μαλακή σόλα και η επένδυση στη φτέρνα απορροφούν κάθε βήμα, και επειδή είναι ελαφριά, δεν τα νιώθετε ούτε μετά από μια ολόκληρη μέρα στο πόδι.'),
  array('questioon' => 'Έχουν τα δάχτυλα αρκετό χώρο;',
    'answer'    => 'Ναι. Το μπροστινό μέρος είναι φαρδύ, ώστε τα δάχτυλα να απλώνουν φυσικά – το σαμπό δεν σφίγγει και δεν πιέζει το πόδι.'),
  array('questioon' => 'Γλιστράνε;',
    'answer'    => 'Όχι. Η σόλα έχει αντιολισθητικό πάτημα – για τα πλακάκια στο νοσοκομείο και στην κουζίνα, αλλά και για βρεγμένα μονοπάτια έξω.'),
  array('questioon' => 'Πώς καθαρίζονται;',
    'answer'    => 'Απλώς σκουπίστε τα με ένα υγρό πανί ή ξεπλύνετέ τα με νερό. Στεγνώνουν γρήγορα και διατηρούνται εύκολα καθαρά.'),
  array('questioon' => 'Ποια χρώματα υπάρχουν;',
    'answer'    => 'Μαύρο και μπεζ. Μπορείτε να παραγγείλετε και περισσότερα ζευγάρια σε διαφορετικά χρώματα.'),
  array('questioon' => 'Μπορώ να τα επιστρέψω ή να τα αλλάξω;',
    'answer'    => 'Ναι. Έχετε 30 ημέρες για επιστροφή χρημάτων. Η αποστολή είναι δωρεάν για παραγγελίες άνω των 70 € και πληρώνετε με αντικαταβολή όταν φτάσει το δέμα.'),
);

$is_tradesman = ( function_exists('noriks_is_type') && noriks_is_type('tradesman') );
$tradesman_faq = array(
  array('questioon' => 'Από τι είναι φτιαγμένες;',
    'answer'    => '56 % λυοσέλ από μπαμπού, 38 % νάιλον και 6 % ελαστάν. Χωρίς βαμβάκι – το νάιλον είναι ενισχυμένο στη φτέρνα και στα δάχτυλα, εκεί που οι κάλτσες φθείρονται περισσότερο. Αντιστέκονται φυσικά στις δυσάρεστες μυρωδιές, απομακρύνουν την υγρασία και είναι πολύ μαλακές στο δέρμα.'),
  array('questioon' => 'Ποιο μέγεθος να διαλέξω;',
    'answer'    => 'Ανάλογα με το νούμερο παπουτσιού (EU): 39–42, 43–45, 46–49. Είστε ανάμεσα σε δύο μεγέθη; Πάρτε το μεγαλύτερο.'),
  array('questioon' => 'Θα μείνουν στεγνά τα πόδια μου;',
    'answer'    => 'Το μπαμπού απομακρύνει την υγρασία από το δέρμα όλη τη βάρδια και ο διχτυωτός αερισμός βγάζει τον ιδρώτα έξω. Δεν σταματούν τον ιδρώτα, αλλά τον κρατούν υπό έλεγχο – ακόμα και σε βαριές μπότες εργασίας.'),
  array('questioon' => 'Μένουν στη θέση τους μέσα στις μπότες;',
    'answer'    => 'Ναι. Η διπλή μανσέτα με γλωττίδα για τράβηγμα και η ταινία καμάρας κρατούν την κάλτσα στη θέση της – δεν μαζεύεται και δεν γλιστράει όλη τη βάρδια.'),
  array('questioon' => 'Αντέχουν μεγάλες βάρδιες;',
    'answer'    => 'Ναι. Το μαλακό μαξιλάρωμα και η ενισχυμένη φτέρνα απαλύνουν κάθε βήμα – για όσους είναι 8–12 ώρες στο πόδι σε μπετόν, χαλίκι ή ανώμαλο έδαφος.'),
  array('questioon' => 'Τι ύψος έχουν;',
    'answer'    => 'Κλασικό ύψος – περίπου 18 cm από τη φτέρνα ως το χείλος της μανσέτας.'),
  array('questioon' => 'Πώς πλένονται;',
    'answer'    => 'Πλύνετέ τις σε κρύο νερό και στεγνώστε τις στον αέρα. Το ύφασμα από μπαμπού κρατά τη μαλακότητα και το σχήμα του ακόμα και μετά από πολλά πλυσίματα.'),
  array('questioon' => 'Μπορώ να τις επιστρέψω;',
    'answer'    => 'Ναι. Έχετε 30 ημέρες για επιστροφή χρημάτων. Η αποστολή είναι δωρεάν για παραγγελίες άνω των 70 € και πληρώνετε με αντικαταβολή όταν φτάσει το δέμα.'),
);

$is_slabproof = ( function_exists('noriks_is_type') && noriks_is_type('slabproof') );
$slabproof_faq = array(
  array('questioon' => 'Ποιο μέγεθος να παραγγείλω; Έχω μεγάλο πόδι.',
    'answer'    => 'Τρία μεγέθη ανάλογα με το νούμερο παπουτσιού (EU): <strong>39–42</strong>, <strong>43–45</strong> και <strong>46–49</strong>. Παραγγείλτε το νούμερο παπουτσιού που φοράτε συνήθως.'),
  array('questioon' => 'Είναι μάλλινες; Δεν αντέχω να με τσιμπάνε.',
    'answer'    => 'Δεν έχουν μαλλί, ούτε μία κλωστή. Τίποτα δεν τσιμπάει, δεν βγάζουν ερεθισμούς και το πόδι δεν βράζει όταν κάνει ζέστη. Η πλέξη τραβά τον ιδρώτα από το δέρμα αντί να τον κρατά.'),
  array('questioon' => 'Δεν θα κολυμπάνε τα πόδια μου στον ιδρώτα;',
    'answer'    => 'Ακριβώς γι’ αυτό είναι φτιαγμένες έτσι. Το αεριζόμενο δίχτυ στο πάνω μέρος του ποδιού και η πλέξη που απομακρύνει την υγρασία παίρνουν τον ιδρώτα από το δέρμα.'),
  array('questioon' => 'Πώς πλένονται; Θέλουν ιδιαίτερη προσοχή;',
    'answer'    => 'Στο πλυντήριο σε κρύο νερό, στεγνωτήριο σε χαμηλή θερμοκρασία, μαζί με τα ρούχα της δουλειάς. Χωρίς πλύσιμο στο χέρι, χωρίς άπλωμα στο σκοινί και χωρίς ειδικό απορρυπαντικό.'),
  array('questioon' => 'Θα αντέξουν στ’ αλήθεια ή θα τρυπήσουν όπως όλες οι άλλες;',
    'answer'    => 'Η φτέρνα και τα δάχτυλα είναι ενισχυμένα με διπλοπλεγμένο νάιλον, ακριβώς εκεί που οι κάλτσες σκίζονται πρώτες. Αν τελικά δεν σας κάνουν, έχετε <strong>30 ημέρες για επιστροφή χρημάτων</strong>.'),
  array('questioon' => 'Πότε θα νιώσω τη διαφορά;',
    'answer'    => 'Το μαξιλάρωμα, από την πρώτη φορά που θα πατήσετε με αυτές. Ότι δεν κατεβαίνουν και μένουν στεγνές, μέσα στη βάρδια. Οι περισσότεροι το καταλαβαίνουν ήδη στον δρόμο για το σπίτι την πρώτη μέρα, και το πραγματικό σημάδι είναι όταν το επόμενο πρωί τις ξαναφοράτε.'),
  array('questioon' => 'Πόσο κοστίζει η αποστολή και πώς πληρώνω;',
    'answer'    => 'Η αποστολή είναι <strong>δωρεάν για παραγγελίες άνω των 70 €</strong> και πληρώνετε με αντικαταβολή όταν παραλάβετε το δέμα.'),
  array('questioon' => 'Κι αν απλώς δεν μου κάνουν;',
    'answer'    => 'Έχετε <strong>30 ημέρες για επιστροφή χρημάτων</strong>. Αν δεν είστε ευχαριστημένοι, επικοινωνήστε μαζί μας και σας επιστρέφουμε τα χρήματα.'),
);

$is_bowl = ( function_exists('noriks_is_type') && noriks_is_type('bowl') );
$bowl_faq = array(
  array('questioon' => 'Για ποιους σκύλους είναι κατάλληλο το μπολ;',
    'answer'    => 'Για <strong>μικρόσωμες ράτσες</strong> — ντάτσχουντ, γαλλικό μπουλντόγκ, σναούτσερ, παγκ, μαλτέζ και παρόμοιες. Το μπολ έχει διάμετρο 15 εκ. και χωρητικότητα περίπου 430 ml.'),
  array('questioon' => 'Σε τι χρησιμεύει η κλίση 15°;',
    'answer'    => 'Το μπολ γέρνει προς τον σκύλο, έτσι η τροφή γλιστράει προς το μέρος του και το κεφάλι με τον αυχένα βρίσκονται σε πιο φυσική θέση. Ο σκύλος δεν χρειάζεται να χώνει τη μύτη στη γωνία του μπολ ούτε να λυγίζει τον αυχένα ως το πάτωμα.'),
  array('questioon' => 'Γιατί είναι υπερυψωμένο;',
    'answer'    => 'Η βάση των 11 εκ. ανεβάζει το μπολ πιο κοντά στο ύψος του σκύλου, οπότε τρώει όρθιος, με λιγότερο λύγισμα αυχένα και πλάτης. Αυτό είναι ιδιαίτερα άνετο για ηλικιωμένους σκύλους.'),
  array('questioon' => 'Μπορώ να το χρησιμοποιήσω για νερό;',
    'answer'    => 'Ναι. Το μπολ είναι από ανοξείδωτο ατσάλι και είναι εξίσου κατάλληλο για τροφή και για νερό. Πολλοί ιδιοκτήτες παίρνουν δύο — ένα για τροφή, ένα για νερό.'),
  array('questioon' => 'Πώς καθαρίζεται;',
    'answer'    => 'Ξεπλύνετε το μπολ με ζεστό νερό και υγρό πιάτων. Το λείο ατσάλι δεν απορροφά οσμές και δεν κρατά υπολείμματα τροφής όπως το πλαστικό.'),
  array('questioon' => 'Γλιστράει στο πάτωμα;',
    'answer'    => 'Η βάση είναι σταθερή και δεν αναποδογυρίζει όταν τρώει ο σκύλος. Σε πολύ λεία δάπεδα προτείνουμε ένα αντιολισθητικό υπόστρωμα κάτω από τη βάση.'),
  array('questioon' => 'Μπορώ να το επιστρέψω;',
    'answer'    => 'Ναι, έχετε <strong>30 ημέρες</strong> για επιστροφή χρημάτων. Αρκεί ένα e-mail, χωρίς έντυπα.'),
);

$is_pal = ( function_exists('noriks_is_type') && noriks_is_type('pal') );
$pal_faq = array(
  array(
    'questioon' => 'Σε τι χρησιμεύει η δεύτερη λαβή;',
    'answer'    => 'Στο <strong>σήκωμα</strong>. Την κάτω λαβή την πιάνετε όταν σηκώνεστε από την πολυθρόνα, από το κρεβάτι ή από χαμηλή καρέκλα — η πίεση πάει κάθετα προς τα κάτω, οπότε δεν χρειάζεται να σκύψετε μπροστά ούτε να ζητήσετε βοήθεια.',
  ),
  array(
    'questioon' => 'Στέκεται πραγματικά μόνο του;',
    'answer'    => 'Ναι. Η βάση έχει <strong>τέσσερα λαστιχένια πόδια</strong> που κρατούν το μπαστούνι όρθιο όταν το αφήνετε. Δεν πέφτει στο πάτωμα, οπότε δεν χρειάζεται να σκύψετε να το πιάσετε.',
  ),
  array(
    'questioon' => 'Γλιστράει σε λεία δάπεδα;',
    'answer'    => 'Όχι. Τα πόδια είναι από αντιολισθητικό λάστιχο και κρατούν σε πλακάκι, παρκέ και laminate. Η βάση προσαρμόζεται και σε ανώμαλο έδαφος έξω.',
  ),
  array(
    'questioon' => 'Πώς λειτουργεί ο φακός;',
    'answer'    => 'Ο φακός είναι ενσωματωμένος στη λαβή και ανάβει με ένα κουμπί. Φωτίζει τον δρόμο μπροστά σας — για τη νυχτερινή διαδρομή ως το μπάνιο ή για βόλτα το σούρουπο.',
  ),
  array(
    'questioon' => 'Τι κάνει ο συναγερμός;',
    'answer'    => 'Πατώντας το κουμπί ενεργοποιείται ένα <strong>δυνατό ηχητικό σήμα</strong>, που ειδοποιεί τους δικούς σας αν πέσετε ή χρειαστείτε βοήθεια.',
  ),
  array(
    'questioon' => 'Ρυθμίζεται το ύψος;',
    'answer'    => 'Ναι. Το ύψος ρυθμίζεται σε λίγα δευτερόλεπτα, χωρίς εργαλεία, οπότε το μπαστούνι ταιριάζει σε κάθε ανάστημα.',
  ),
  array(
    'questioon' => 'Διπλώνει;',
    'answer'    => 'Ναι. Διπλώνει σε λίγα μέρη και χωράει σε τσάντα ή στο ντουλαπάκι του αυτοκινήτου — πρακτικό για ταξίδια και επισκέψεις στον γιατρό.',
  ),
  array(
    'questioon' => 'Μπορώ να το επιστρέψω;',
    'answer'    => 'Ναι, έχετε <strong>30 ημέρες</strong> για επιστροφή χρημάτων ή αλλαγή. Αρκεί ένα e-mail, χωρίς φόρμες.',
  ),
);

$is_red = ( function_exists('noriks_is_type') && noriks_is_type('red') );
$red_faq = array(
  array(
    'questioon' => 'Πώς βοηθά η θεραπεία με κόκκινο φως στο σύνδρομο καρπιαίου σωλήνα;',
    'answer'    => 'Το κόκκινο και το υπέρυθρο φως διεισδύει στον ιστό και διεγείρει την <strong>παραγωγή κυτταρικής ενέργειας (ATP)</strong>, κάτι που βοηθά να καταλαγιάσει η φλεγμονή γύρω από το μέσο νεύρο, να βελτιωθεί η κυκλοφορία και να υποστηριχθεί η φυσική επούλωση.',
  ),
  array(
    'questioon' => 'Πόσο χρειάζεται για τα πρώτα αποτελέσματα;',
    'answer'    => 'Οι περισσότεροι χρήστες νιώθουν λιγότερο νυχτερινό μούδιασμα μέσα σε <strong>1 – 2 εβδομάδες</strong>. Πιο αισθητή αλλαγή στη δύναμη λαβής έρχεται συνήθως γύρω στην τέταρτη εβδομάδα. Συνιστούμε τακτική, καθημερινή χρήση για τουλάχιστον οκτώ εβδομάδες.',
  ),
  array(
    'questioon' => 'Είναι ασφαλές για καθημερινή χρήση;',
    'answer'    => 'Ναι. Η συσκευή είναι σχεδιασμένη για <strong>καθημερινές συνεδρίες 15 λεπτών</strong>. Το φως σε αυτές τις δόσεις δεν ζεσταίνει τον ιστό. Η συσκευή σβήνει μόνη της στο τέλος της συνεδρίας.',
  ),
  array(
    'questioon' => 'Δουλεύει και για τα δύο χέρια;',
    'answer'    => 'Ναι, η ταινία μπαίνει <strong>και στο αριστερό και στο δεξί χέρι</strong>. Αν έχετε ενόχληση και στα δύο, κάντε δύο συνεχόμενες συνεδρίες των 15 λεπτών ή επιλέξτε το πακέτο με δύο συσκευές.',
  ),
  array(
    'questioon' => 'Σε ποια μεγέθη χεριού ταιριάζει;',
    'answer'    => 'Η ελαστική ταινία με ρυθμιζόμενο λουράκι ταιριάζει στα <strong>περισσότερα μεγέθη χεριού ενήλικα</strong>, ακόμα και στα μεγαλύτερα. Το άνοιγμα για τον αντίχειρα κρατά τη συσκευή στη θέση της σε όλη τη συνεδρία.',
  ),
  array(
    'questioon' => 'Τι περιέχει η συσκευασία;',
    'answer'    => '1× ταινία NORIKS RED, <strong>1× καλώδιο φόρτισης USB-C</strong> και οδηγίες με το συνιστώμενο πρωτόκολλο θεραπείας.',
  ),
  array(
    'questioon' => 'Πόσο κρατά η μπαταρία;',
    'answer'    => 'Μία φόρτιση αρκεί για <strong>έως 4 συνεδρίες</strong>. Η συσκευή φορτίζει με καλώδιο USB-C, οπότε τη φορτίζετε από φορτιστή κινητού ή από laptop.',
  ),
  array(
    'questioon' => 'Αντικαθιστά τον γιατρό;',
    'answer'    => 'Όχι. Το NORIKS RED είναι συσκευή οικιακής χρήσης και <strong>δεν αντικαθιστά την ιατρική εξέταση</strong> ούτε τη θεραπεία που σας έχει συνταγογραφηθεί. Σε επίμονες ή έντονες ενοχλήσεις απευθυνθείτε σε γιατρό.',
  ),
  array(
    'questioon' => 'Μπορώ να το επιστρέψω;',
    'answer'    => 'Ναι, έχετε <strong>30 ημέρες</strong> για επιστροφή χρημάτων ή αλλαγή. Αρκεί ένα e-mail, χωρίς φόρμες.',
  ),
);

$is_kneeheat = ( function_exists('noriks_is_type') && noriks_is_type('kneeheat') );
$kneeheat_faq = array(
  array(
    'questioon' => 'Πώς λειτουργεί στην πράξη η συσκευή;',
    'answer'    => 'Η θερμότητα έως <strong>42 °C</strong> διαστέλλει τα αιμοφόρα αγγεία και διευκολύνει τη ροή του αίματος προς τους βαθύτερους ιστούς. Η ρυθμική συμπίεση με αέρα απομακρύνει το συσσωρευμένο υγρό και φέρνει φρέσκο αίμα, ενώ η δόνηση <strong>60 Hz</strong> χαλαρώνει τη δυσκαμψία γύρω από την άρθρωση. Και οι τρεις θεραπείες λειτουργούν ταυτόχρονα.',
  ),
  array(
    'questioon' => 'Για ποιες ενοχλήσεις προορίζεται;',
    'answer'    => 'Για χρόνιες ενοχλήσεις που εμφανίστηκαν σταδιακά — δύσκαμπτο, πονεμένο ή πρησμένο γόνατο που εμφανίζεται με την ηλικία και την καταπόνηση. Σε πρόσφατο τραυματισμό, πρόσφατη επέμβαση ή διαταραχές κυκλοφορίας, συμβουλευτείτε πρώτα τον γιατρό σας.',
  ),
  array(
    'questioon' => 'Πόσο διαρκεί μία συνεδρία;',
    'answer'    => '<strong>12 λεπτά.</strong> Η συσκευή ξεκινά με ένα κουμπί και σταματά μόνη της στο τέλος της συνεδρίας.',
  ),
  array(
    'questioon' => 'Πότε θα νιώσω τη διαφορά;',
    'answer'    => 'Πολλοί νιώθουν το γόνατο πιο χαλαρό ήδη μετά την πρώτη συνεδρία. Πιο αισθητή αλλαγή έρχεται συνήθως μετά από <strong>7 έως 14 ημέρες</strong> καθημερινής χρήσης.',
  ),
  array(
    'questioon' => 'Μπορώ να το χρησιμοποιήσω και στα δύο γόνατα;',
    'answer'    => 'Ναι. Το περιτύλιγμα ταιριάζει στο αριστερό και στο δεξί πόδι — αν ενοχλούν και τα δύο, κάντε μία συνεδρία στο καθένα.',
  ),
  array(
    'questioon' => 'Σε τι διαφέρει από μια συσκευή TENS ή μια θερμοφόρα;',
    'answer'    => 'Το TENS καλύπτει το σήμα του πόνου και η θερμοφόρα ζεσταίνει μόνο την επιφάνεια και κρυώνει σε λίγα λεπτά. Το KneeHeat συνδυάζει διαρκή θερμότητα, συμπίεση και δόνηση για να δράσει στους βαθύτερους ιστούς.',
  ),
  array(
    'questioon' => 'Χρειάζεται φόρτιση;',
    'answer'    => 'Ναι, η συσκευή είναι ασύρματη και φορτίζει με το καλώδιο USB-C που περιλαμβάνεται. Μία φόρτιση αρκεί για πολλές συνεδρίες.',
  ),
  array(
    'questioon' => 'Ταιριάζει σε κάθε μέγεθος ποδιού;',
    'answer'    => 'Οι ιμάντες ρυθμίζονται και στη συσκευασία υπάρχει και ιμάντας προέκτασης για μεγαλύτερες περιφέρειες ποδιού.',
  ),
);

$is_winecooler = ( function_exists('noriks_is_type') && noriks_is_type('winecooler') );
$winecooler_faq = array(
  array('questioon' => 'Πώς λειτουργεί η προσφορά για περισσότερα τεμάχια;',
    'answer'    => 'Απλώς επιλέξτε την προσφορά <strong>1x τεμ.</strong>, <strong>2x τεμ.</strong> ή <strong>3x τεμ.</strong> — στο καλάθι μπαίνει ο αριθμός ψυκτών κρασιού που επιλέξατε και η έκπτωση υπολογίζεται αυτόματα.'),
  array('questioon' => 'Ποιους τρόπους πληρωμής μπορώ να χρησιμοποιήσω;',
    'answer'    => 'Σε εμάς μπορείτε να πληρώσετε με Apple Pay, Google Pay, Mastercard και Visa.'),
  array('questioon' => 'Πώς λειτουργεί;',
    'answer'    => 'Βάλτε τη ράβδο ψύξης στην κατάψυξη για τουλάχιστον 1 ώρα. Τοποθετήστε την παγωμένη ράβδο στο μπουκάλι κρασιού. Πιείτε μια γουλιά για να κάνετε λίγο χώρο και απολαύστε τέλεια παγωμένο κρασί σε κάθε σερβίρισμα.'),
  array('questioon' => 'Πληροφορίες αποστολής',
    'answer'    => 'Δωρεάν αποστολή για παραγγελίες άνω των 70 €. Ο χρόνος παράδοσης είναι 5–8 εργάσιμες ημέρες από την ημερομηνία αποστολής.'),
  array('questioon' => 'Πολιτική επιστροφών',
    'answer'    => 'Δικαίωμα επιστροφής εντός 30 ημερών. Αν δεν είστε απόλυτα ικανοποιημένοι με την αγορά σας, επικοινωνήστε μαζί μας εντός 30 ημερών από την παραλαβή της παραγγελίας και θα σας βοηθήσουμε με χαρά με την επιστροφή του προϊόντος ή των χρημάτων σας.'),
);

// NORIKS MamaBelt: pogosta vprasanja (kot HR auto_reviews/FAQ_HR_mamabelt.php).
$is_mamabelt = ( function_exists('noriks_is_type') && noriks_is_type('mamabelt') );
$mamabelt_faq = array(
  array('questioon' => 'Πώς τοποθετείται ο προσαρμογέας;',
    'answer'    => 'Σε τέσσερα βήματα: περάστε τον ιμάντα του προσαρμογέα ανάμεσα στο κάθισμα και την πλάτη, οδηγήστε τον κάτω από το κάθισμα (χωρίς να είναι στριμμένος), περάστε την άκρη από το πάνω και το κάτω άνοιγμα της πόρπης και τραβήξτε προς τα κάτω, ώστε ο προσαρμογέας να στερεωθεί καλά.'),
  array('questioon' => 'Πώς δένεται μετά η ζώνη;',
    'answer'    => 'Όπως πάντα – απλώς περάστε το κάτω μέρος της ζώνης ασφαλείας από το άγκιστρο του προσαρμογέα πριν τη δέσετε. Έτσι το κάτω μέρος της ζώνης μένει χαμηλά, πάνω από τους μηρούς.'),
  array('questioon' => 'Θα χαλαρώσει στο κάθισμα;',
    'answer'    => 'Ο ιμάντας του προσαρμογέα έχει ρυθμιζόμενο μήκος και, αφού σφίξει, κρατά σταθερά. Το εσωτερικό στρώμα του προσαρμογέα είναι από ατσάλι και το εξωτερικό από θερμοπλαστικό καουτσούκ.'),
  array('questioon' => 'Ταιριάζει στο αυτοκίνητό μου;',
    'answer'    => 'Ο προσαρμογέας τοποθετείται στο κάθισμα και ο ιμάντας ρυθμίζεται σε μήκος, γι’ αυτό ταιριάζει στα περισσότερα τυπικά καθίσματα αυτοκινήτου.'),
  array('questioon' => 'Μπορώ να τον χρησιμοποιώ και μετά την εγκυμοσύνη;',
    'answer'    => 'Ναι. Αν και σχεδιάστηκε για την εγκυμοσύνη, ταιριάζει σε όποιον ενοχλεί το κάτω μέρος της ζώνης πάνω στην κοιλιά.'),
  array('questioon' => 'Ποια χρώματα υπάρχουν;',
    'answer'    => 'Μαύρο και ροζ.'),
  array('questioon' => 'Υπάρχει έκπτωση για περισσότερα τεμάχια;',
    'answer'    => 'Ναι – με την αγορά 2 ή 3 τεμαχίων η τιμή ανά τεμάχιο είναι χαμηλότερη. Τις προσφορές θα τις δείτε πάνω από το κουμπί παραγγελίας.'),
  array('questioon' => 'Τι γίνεται αν δεν μου ταιριάζει;',
    'answer'    => 'Έχετε 30 ημέρες για επιστροφή χρημάτων. Η αποστολή είναι δωρεάν για παραγγελίες άνω των 70 € και πληρώνετε με αντικαταβολή όταν φτάσει το δέμα.'),
);

$faq_pick = function( $title, $list ) use ( $is_p6_tank, $p6_tank_faq, $is_p6_utilitypants, $p6_utilitypants_faq, $is_p6_puretitan, $p6_puretitan_faq, $is_p6_gordura, $p6_gordura_faq, $is_p6_leash, $p6_leash_faq, $is_p6_grandpa, $p6_grandpa_faq, $is_p6_straw, $p6_straw_faq, $is_p6_kneesleeve, $p6_kneesleeve_faq, $is_shapeshorts, $shapeshorts_faq, $is_shiftclog, $shiftclog_faq, $is_mamabelt, $mamabelt_faq, $is_winecooler, $winecooler_faq, $is_slim, $slim_faq, $is_tradesman, $tradesman_faq, $is_slabproof, $slabproof_faq, $is_bowl, $bowl_faq, $is_snug, $snug_faq, $is_kompwom, $kompwom_faq, $is_pal, $pal_faq, $is_red, $red_faq, $is_kneeheat, $kneeheat_faq, $is_hyd_faq, $hyd_faq, $is_cloud_faq, $cloud_faq, $is_cloath_faq, $cloath_faq, $is_controlpro_faq, $controlpro_faq, $is_ortopas_faq, $ortopas_faq, $is_bunion_faq, $bunion_faq, $is_fisiorest_faq, $fisiorest_faq, $is_norikshers_faq, $norikshers_faq, $is_leakboxers_faq, $leakboxers_faq, $is_kompmajice_faq, $kompmajice_faq, $is_jastuk_faq, $jastuk_faq, $is_kidsnest_faq, $kidsnest_faq, $is_kneefix_faq, $kneefix_faq ) {
  $t = (string) $title;
  // GR product-info FAQ container title token ("προϊόν" = product).
  $is_info = function_exists('mb_stripos')
    ? ( mb_stripos( $t, 'προϊόν' ) !== false )
    : ( stripos( $t, 'προϊόν' ) !== false );
  if ( $is_snug && $is_info ) { return $snug_faq; }
  if ( $is_kompwom && $is_info ) { return $kompwom_faq; }
  if ( $is_p6_tank && $is_info ) { return $p6_tank_faq; }
  if ( $is_p6_utilitypants && $is_info ) { return $p6_utilitypants_faq; }
  if ( $is_p6_puretitan && $is_info ) { return $p6_puretitan_faq; }
  if ( $is_p6_gordura && $is_info ) { return $p6_gordura_faq; }
  if ( $is_p6_leash && $is_info ) { return $p6_leash_faq; }
  if ( $is_p6_grandpa && $is_info ) { return $p6_grandpa_faq; }
  if ( $is_p6_straw && $is_info ) { return $p6_straw_faq; }
  if ( $is_p6_kneesleeve && $is_info ) { return $p6_kneesleeve_faq; }
  if ( $is_shapeshorts && $is_info ) { return $shapeshorts_faq; }
  if ( $is_shiftclog && $is_info ) { return $shiftclog_faq; }
  if ( $is_tradesman && $is_info ) { return $tradesman_faq; }
  if ( $is_slim && $is_info ) { return $slim_faq; }
  if ( $is_slabproof && $is_info ) { return $slabproof_faq; }
  if ( $is_bowl && $is_info ) { return $bowl_faq; }
  if ( $is_mamabelt && $is_info ) { return $mamabelt_faq; }
  if ( $is_winecooler && $is_info ) { return $winecooler_faq; }
  if ( $is_pal && $is_info ) { return $pal_faq; }
  if ( $is_red && $is_info ) { return $red_faq; }
  if ( $is_kneeheat && $is_info ) { return $kneeheat_faq; }
  if ( $is_kneefix_faq && $is_info ) { return $kneefix_faq; }
  if ( $is_controlpro_faq && $is_info ) { return $controlpro_faq; }
  if ( $is_kidsnest_faq && $is_info )   { return $kidsnest_faq; }
  if ( $is_jastuk_faq && $is_info )     { return $jastuk_faq; }
  if ( $is_leakboxers_faq && $is_info ) { return $leakboxers_faq; }
  if ( $is_kompmajice_faq && $is_info ) { return $kompmajice_faq; }
  if ( $is_norikshers_faq && $is_info ) { return $norikshers_faq; }
  if ( $is_fisiorest_faq && $is_info ) { return $fisiorest_faq; }
  if ( $is_bunion_faq && $is_info )    { return $bunion_faq; }
  if ( $is_ortopas_faq && $is_info )   { return $ortopas_faq; }
  if ( $is_cloath_faq && $is_info )  { return $cloath_faq; }
  if ( $is_cloud_faq && $is_info )   { return $cloud_faq; }
  if ( $is_hyd_faq && $is_info )     { return $hyd_faq; }
  return $list;
};
?>





<section class="faq-section">
  <h2>Συχνές ερωτήσεις</h2>


   <!-- first faq container -->
      <div class="faq-container">
         <h4 style="text-align:left; font-size: 1rem;
            font-weight: 700;
            color: #222223;
            margin-bottom: 10px; "><?php echo get_field('faq_title_1', 'option'); ?></h4>
            <?php
              $faq_list = $faq_pick( get_field('faq_title_1', 'option'), $faq_list );
              if( $faq_list && is_array($faq_list) ):
                      foreach( $faq_list as $faq_item ):
              ?>
                    <div class="faq-item">
                      <button class="faq-question">
                         <?php echo function_exists('noriks_no_free_exchange') ? noriks_no_free_exchange( $faq_item["questioon"] ) : $faq_item["questioon"]; ?>
                        <span class="arrow">&#9660;</span>
                      </button>
                      <div class="faq-answer">
                        <p>  <?php echo $faq_item["answer"]; ?></p>
                      </div>
                    </div>
          <?php endforeach;
            endif;
            ?>
      </div>
    <!-- first faq container -->

     <!-- 2 faq container -->
      <div class="faq-container">
          <br/>
         <h4 style="text-align:left; font-size: 1rem;
            font-weight: 700;
            color: #001e36;
            margin-bottom: 10px; "><?php echo get_field('faq_title_2', 'option'); ?></h4>
            <?php
              $faq_list2 = $faq_pick( get_field('faq_title_2', 'option'), $faq_list2 );
              if( $faq_list2 && is_array($faq_list2) ):
                      foreach( $faq_list2 as $faq_item ):
              ?>
                    <div class="faq-item">
                      <button class="faq-question">
                         <?php echo function_exists('noriks_no_free_exchange') ? noriks_no_free_exchange( $faq_item["questioon"] ) : $faq_item["questioon"]; ?>
                        <span class="arrow">&#9660;</span>
                      </button>
                      <div class="faq-answer">
                        <p>  <?php echo $faq_item["answer"]; ?></p>
                      </div>
                    </div>
          <?php endforeach;
            endif;
            ?>
      </div>
        <!-- 2 faq container -->

     <!-- 3 faq container -->
      <div class="faq-container">
          <br/>
         <h4 style="text-align:left; font-size: 1rem;
            font-weight: 700;
            color: #001e36;
            margin-bottom: 10px; "><?php echo get_field('faq_title_3', 'option'); ?></h4>
            <?php
              $faq_list3 = $faq_pick( get_field('faq_title_3', 'option'), $faq_list3 );
              if( $faq_list3 && is_array($faq_list3) ):
                      foreach( $faq_list3 as $faq_item ):
              ?>
                    <div class="faq-item">
                      <button class="faq-question">
                         <?php echo function_exists('noriks_no_free_exchange') ? noriks_no_free_exchange( $faq_item["questioon"] ) : $faq_item["questioon"]; ?>
                        <span class="arrow">&#9660;</span>
                      </button>
                      <div class="faq-answer">
                        <p>  <?php echo $faq_item["answer"]; ?></p>
                      </div>
                    </div>
          <?php endforeach;
            endif;
            ?>
      </div>
  <!-- 3 faq container -->

</section>

<script>
  document.querySelectorAll('.faq-question').forEach(button => {
    button.addEventListener('click', () => {
      const faqAnswer = button.nextElementSibling;
      const arrow = button.querySelector('.arrow');

      if (faqAnswer.style.maxHeight) {
        faqAnswer.style.maxHeight = null;
        arrow.style.transform = 'rotate(0deg)';
      } else {
        document.querySelectorAll('.faq-answer').forEach(item => {
          item.style.maxHeight = null;
        });
        document.querySelectorAll('.arrow').forEach(item => {
          item.style.transform = 'rotate(0deg)';
        });
        faqAnswer.style.maxHeight = faqAnswer.scrollHeight + 'px';
        arrow.style.transform = 'rotate(180deg)';
      }
    });
  });
</script>
