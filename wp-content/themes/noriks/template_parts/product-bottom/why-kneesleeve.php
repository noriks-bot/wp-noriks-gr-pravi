<?php
/**
 * NORIKS KneeSleeve — kompresijske navlake za koljena i noge: why sekcije po strukturi originala (reabtec.com/products/knitec-compression-supports-for-knees-and-legs).
 *
 * STRUKTURA ORIGINALA:
   1. trak logotipov medijev (Runner's World, Men's Health) - pri nas trak 4 prednosti z ikonami (tujih medijev in znamk ne kazemo)
   2. Our Athletes Trust: karusel fotografij sportnikov z imeni in opisi - pri nas mreza 3 fotografij sportnikov (3 v vrsti) z opisom sporta; imena tujih sportnikov, klubov in znamk izpuscena, logotipi na oblacilih odstranjeni
   3. video levo, besedilo desno: Regain control of your performance and mobility - pri nas video z originala (kader brez tuje znamke) + besedilo
   4. besedilo levo, animacija desno: Relieve pain and protect your knees - pri nas animacija z originala (mp4) + besedilo o oporu in stabilnosti (brez zdravstvenih trditev)
   5. promo trak BUY 2 GET 1 FREE - IZPUSCENO (tekoci promo trak, ponudbe ne nudimo)
   6. slika levo, besedilo desno: Reducing inflammation and swelling - pri nas slika z originala + besedilo o udobju kompresije (brez zdravstvenih trditev)
   7. besedilo levo, slika desno: One Solution. Multiple Conditions (seznam stanj) - pri nas slika z lokaliziranim seznamom aktivnosti (diagnoze zamenjane z aktivnostmi) + besedilo, nosenje v paru
   8. mnenja Trustpilot (kartice z mnenji) - pri nas 3 kartice mnenj z zvezdicami; Trustpilot in tuja ocena izpuscena, zdravstvene trditve izpuscene
   9. mreza 3 slik + besedilo: KniTec V2 is here - Lighter. Cooler. Stronger. - pri nas naslov + besedilo, pod tem mreza 3 slik (lokalizirane infografike)
   10. slika (tablica velikosti) + besedilo: New sizing - pri nas slika tablice (HR, samo EU cm) + tabela velikosti
   11. Beware of imitations + Over 46,000 athletes (samo besedilo) - IZPUSCENO: tuja znamka in tuje stevilo kupcev (nase stevilo v NORIKS pogojih)
   12. Customer Reviews s fotografijami - pri nas 3 kartice mnenj s fotografijami kupcev
   13. FAQ - pri nas FAQ v sekciji mnenj (Informacije o proizvodu)
   14. Featured collections, blog, Need help - IZPUSCENO (drugi izdelki tuje trgovine)
   15. Instagram galerija: Real people. Real results. - pri nas karusel 5 fotografij (napisi na majicah lokalizirani v NORIKS)
 * BARVA ORIGINALA: #d8dc1e (neonsko rumena barva znamke na slikah in vodnih zigih originala, crni izdelki); svetel ton za --bg #f6f7dc, akcent #5c5e0c
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }
$wsk_img = get_template_directory_uri() . '/img/kneesleeve/';
$wsk_svg = '<svg viewBox="0 0 24 24" width="26" height="26" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">';
?>
<div class="wsknee">

<section class="wsknee__s wsknee__s--bg wsknee__traka"><div class="wsknee__v wsknee__tmreza">
  <div class="wsknee__tk"><span class="wsknee__ti"><?php echo $wsk_svg; ?><path d="M12 3c3 3.5 5 6.3 5 9a5 5 0 0 1-10 0c0-2.7 2-5.5 5-9z"/></svg></span><div class="wsknee__tt"><strong>Ελαφριές και διαπνέουσες</strong><span>Πλέξη που αναπνέει και στις μεγάλες προπονήσεις</span></div></div>
  <div class="wsknee__tk"><span class="wsknee__ti"><?php echo $wsk_svg; ?><rect x="4" y="5" width="16" height="5" rx="2.5"/><path d="M7 7.5h.01M10 7.5h.01M13 7.5h.01M16 7.5h.01"/><path d="M8 10v9M16 10v9"/></svg></span><div class="wsknee__tt"><strong>Αντιολισθητική σιλικόνη</strong><span>Μένουν στη θέση τους και στις μεγάλες αποστάσεις</span></div></div>
  <div class="wsknee__tk"><span class="wsknee__ti"><?php echo $wsk_svg; ?><circle cx="12" cy="12" r="8.5"/><circle cx="12" cy="12" r="4.5"/><circle cx="12" cy="12" r="1"/></svg></span><div class="wsknee__tt"><strong>Στοχευμένη συμπίεση</strong><span>Αγκαλιάζει γόνατο, γάμπα και μηρό</span></div></div>
  <div class="wsknee__tk"><span class="wsknee__ti"><?php echo $wsk_svg; ?><circle cx="14" cy="4.5" r="2"/><path d="M8 21l3-6 3 2v4M6 12l3-3 4 1 3 3 3 1"/></svg></span><div class="wsknee__tt"><strong>Για κάθε άθλημα</strong><span>Τρέξιμο, γυμναστήριο, ποδόσφαιρο, Hyrox</span></div></div>
</div></section>

<section class="wsknee__s"><div class="wsknee__v">
  <div class="wsknee__kicker wsknee__c">Τις φορούν όσοι προπονούνται</div>
  <h2 class="wsknee__h2 wsknee__c">Οι αθλητές τις εμπιστεύονται – <em>στον στίβο, στο γήπεδο και στο γυμναστήριο</em></h2>
  <p class="wsknee__p wsknee__c">Προπονητές, δρομείς και αθλητές αγώνων τις φορούν εκεί όπου τα γόνατα και τα πόδια δουλεύουν περισσότερο: στον στίβο, στο γυμναστήριο και στους αγώνες. Η συμπίεση ακολουθεί κάθε κίνηση και οι επιγονατίδες μένουν στη θέση τους από την πρώτη ως την τελευταία επανάληψη.</p>
  <div class="wsknee__grid wsknee__g3">
    <div class="wsknee__k"><div class="wsknee__km"><img src="<?php echo esc_url( $wsk_img . 'noriks-kneesleeve-sportas-1.webp' ); ?>" alt="Αθλητής σε στίβο με επιγονατίδες συμπίεσης στα πόδια" loading="eager" decoding="async"></div><div class="wsknee__kt"><span class="wsknee__oz">Στίβος</span><strong>Προπονητής αθλητικής απόδοσης</strong><p>Κάθε μέρα στον στίβο: ταχύτητα, δύναμη και σωστή κίνηση – με συμπίεση που δεν ενοχλεί.</p></div></div>
    <div class="wsknee__k"><div class="wsknee__km"><img src="<?php echo esc_url( $wsk_img . 'noriks-kneesleeve-sportasica-2.webp' ); ?>" alt="Αθλήτρια ξεκουράζεται σε στίβο φορώντας επιγονατίδες συμπίεσης" loading="eager" decoding="async"></div><div class="wsknee__kt"><span class="wsknee__oz">Τρέξιμο</span><strong>Δρομέας μεγάλων αποστάσεων</strong><p>Χιλιόμετρα σε στίβο και δρόμο – οι επιγονατίδες δεν κατεβαίνουν και δεν ερεθίζουν ούτε στις μεγάλες προπονήσεις.</p></div></div>
    <div class="wsknee__k"><div class="wsknee__km"><img src="<?php echo esc_url( $wsk_img . 'noriks-kneesleeve-sportas-3.webp' ); ?>" alt="Αθλητής Hyrox με σάκο στους ώμους και επιγονατίδα συμπίεσης στο γόνατο" loading="eager" decoding="async"></div><div class="wsknee__kt"><span class="wsknee__oz">Αγώνες Hyrox</span><strong>Αθλητής αγώνων και προπονητής</strong><p>Προβολές, καθίσματα και μεταφορά βάρους – αίσθηση σταθερότητας στο γόνατο σε όλο τον αγώνα.</p></div></div>
  </div>
  <p class="wsknee__zak">Από την πρώτη προπόνηση ως τον αγώνα – επιγονατίδες που δουλεύουν μαζί σας.</p>
</div></section>

<section class="wsknee__s wsknee__s--bg"><div class="wsknee__v wsknee__dva">
  <div class="wsknee__media"><video src="<?php echo esc_url( get_template_directory_uri() . '/img/kneesleeve/noriks-kneesleeve-pokret-video.mp4' ); ?>" poster="<?php echo esc_url( get_template_directory_uri() . '/img/kneesleeve/noriks-kneesleeve-pokret-video.jpg' ); ?>" autoplay muted loop playsinline webkit-playsinline preload="auto"></video><span class="wsknee__znacka">Νέα γενιά</span></div>
  <div>
    <div class="wsknee__kicker">Κινητικότητα και απόδοση</div>
    <h2 class="wsknee__h2">Πάρτε ξανά τον έλεγχο <em>της κίνησής σας</em></h2>
    <p class="wsknee__p">Περισσότερη <em>άνεση</em>, περισσότερη <em>στήριξη</em> και καλύτερη <em>αίσθηση στην κίνηση</em> – αυτή είναι η υπόσχεση του νέου μοντέλου. Όταν τα γόνατα σας βαραίνουν μετά από μια κουραστική μέρα ή μια σκληρή προπόνηση, κάθε βήμα μπορεί να γίνει πρόκληση.</p>
    <p class="wsknee__p">Γι' αυτό οι επιγονατίδες NORIKS KneeSleeve έχουν στοχευμένη ενίσχυση γύρω από το γόνατο και κατά μήκος όλου του ποδιού – για να κινείστε πιο ελεύθερα, να προπονείστε με περισσότερη σιγουριά και να ζείτε χωρίς περιορισμούς. Η πλέξη συμπίεσης αγκαλιάζει γόνατο, γάμπα και μηρό και ακολουθεί κάθε κίνηση.</p>
    <ul class="wsknee__kv">
      <li><em>Στοχευμένη συμπίεση</em> – στήριξη γύρω από το γόνατο και κατά μήκος του ποδιού</li>
      <li><em>Πλέξη που ακολουθεί την κίνηση</em> – χωρίς περιορισμούς</li>
      <li><em>Τελείωμα σιλικόνης</em> – η επιγονατίδα μένει στη θέση της</li>
    </ul>
    <p class="wsknee__zak">Κινηθείτε πιο ελεύθερα – βήμα βήμα.</p>
  </div>
</div></section>

<section class="wsknee__s"><div class="wsknee__v wsknee__dva wsknee__dva--rev">
  <div class="wsknee__media"><video src="<?php echo esc_url( get_template_directory_uri() . '/img/kneesleeve/noriks-kneesleeve-koljeno-video.mp4' ); ?>" poster="<?php echo esc_url( get_template_directory_uri() . '/img/kneesleeve/noriks-kneesleeve-koljeno-video.jpg' ); ?>" autoplay muted loop playsinline webkit-playsinline preload="auto"></video></div>
  <div>
    <div class="wsknee__kicker">Στήριξη στο γόνατο</div>
    <h2 class="wsknee__h2">Σταθερότητα και προστασία <em>για τα γόνατά σας</em></h2>
    <p class="wsknee__p">Οι επιγονατίδες αγκαλιάζουν τα γόνατα σαν δεύτερο δέρμα και προσφέρουν ακριβή, ομοιόμορφη στήριξη γύρω από την άρθρωση. Δεν σφίγγουν σε ένα σημείο, αλλά κατανέμουν την πίεση σε όλη την επιφάνεια – έτσι σχεδόν δεν τις νιώθετε.</p>
    <p class="wsknee__p">Σας συνοδεύουν σε παρατεταμένη ή έντονη προσπάθεια και προσφέρουν <em>μεγαλύτερη σταθερότητα</em> και <em>άνεση με διάρκεια</em> – από το ζέσταμα ως το τελευταίο χιλιόμετρο. Πολλοί τις φορούν και σε μεγάλους περιπάτους ή όταν είναι όλη μέρα στο πόδι.</p>
    <ul class="wsknee__kv">
      <li><em>Δεύτερο δέρμα</em> – λεπτή πλέξη μόλις 2 mm</li>
      <li><em>Ομοιόμορφη στήριξη</em> – χωρίς σημεία πίεσης</li>
      <li><em>Για παρατεταμένη προσπάθεια</em> – άνετες ακόμα και μετά από πολλές ώρες</li>
    </ul>
    <p class="wsknee__zak">Περισσότερη σιγουριά σε κάθε βήμα.</p>
  </div>
</div></section>

<section class="wsknee__s wsknee__s--bg"><div class="wsknee__v wsknee__dva">
  <div class="wsknee__media"><img src="<?php echo esc_url( $wsk_img . 'noriks-kneesleeve-kompresija.webp' ); ?>" alt="Οι επιγονατίδες συμπίεσης αγκαλιάζουν γόνατο και γάμπα" loading="eager" decoding="async"></div>
  <div>
    <div class="wsknee__kicker">Κατά και μετά την προπόνηση</div>
    <h2 class="wsknee__h2">Ευχάριστη συμπίεση <em>και πιο ελαφριά πόδια</em></h2>
    <p class="wsknee__p">Οι επιγονατίδες είναι φτιαγμένες για να τις φοράτε κατά τη διάρκεια της προπόνησης και μετά από αυτήν. Η ομοιόμορφη συμπίεση αγκαλιάζει τους μυς του μηρού και της γάμπας, έτσι οι μύες «τρέμουν» λιγότερο στην κίνηση και η κούραση αντέχεται πιο εύκολα.</p>
    <p class="wsknee__p">Γι' αυτό πολλοί τις κρατούν στα πόδια και μετά την άσκηση – για πιο ευχάριστη αίσθηση όσο ξεκουράζεστε, επιστρέφετε στο σπίτι ή κάνετε διατάσεις. Η πλέξη αναπνέει, οπότε ούτε μετά από πολύωρη χρήση ζεσταίνει ή κολλάει.</p>
    <ul class="wsknee__kv">
      <li><em>Στη διάρκεια της προπόνησης</em> – αίσθηση σταθερότητας και ελέγχου</li>
      <li><em>Μετά την προπόνηση</em> – ευχάριστη συμπίεση όσο ξεκουράζεστε</li>
      <li><em>Πλέξη που αναπνέει</em> – στεγνή και ευχάριστη αίσθηση</li>
    </ul>
    <p class="wsknee__zak">Από το ζέσταμα ως τις διατάσεις – με το ίδιο ζευγάρι.</p>
  </div>
</div></section>

<section class="wsknee__s"><div class="wsknee__v wsknee__dva wsknee__dva--rev">
  <div class="wsknee__media wsknee__media--kv"><img src="<?php echo esc_url( $wsk_img . 'noriks-kneesleeve-za-sve-aktivnosti-gr.webp' ); ?>" alt="Επιγονατίδες συμπίεσης για τρέξιμο, γυμναστήριο, ποδόσφαιρο, πεζοπορία και πολύωρη ορθοστασία" loading="eager" decoding="async"></div>
  <div>
    <div class="wsknee__kicker">Ένα προϊόν, πολλές περιστάσεις</div>
    <h2 class="wsknee__h2">Μία λύση <em>για ό,τι κι αν κάνετε</em></h2>
    <p class="wsknee__p">Από το τρέξιμο και το γυμναστήριο ως το ποδόσφαιρο, την πεζοπορία ή μια δουλειά όπου στέκεστε όλη μέρα – οι επιγονατίδες συμπίεσης προσαρμόζονται στις ανάγκες σας και προσφέρουν αξιόπιστη άνεση, σταθερότητα και προστασία σε κάθε βήμα.</p>
    <p class="wsknee__p">Για ομοιόμορφη στήριξη συνιστούμε να φοριούνται σε <em>ζευγάρι</em> – γιατί όταν το ένα γόνατο ζορίζεται, το άλλο αναλαμβάνει το βάρος. Γι' αυτό οι επιγονατίδες έρχονται σε ζευγάρι, για το αριστερό και το δεξί πόδι.</p>
    <div class="wsknee__red3">
      <div><span class="wsknee__pi"><?php echo $wsk_svg; ?><circle cx="14" cy="4.5" r="2"/><path d="M8 21l3-6 3 2v4M6 12l3-3 4 1 3 3 3 1"/></svg></span><strong>Τρέξιμο</strong><span>δρόμοι και στίβος</span></div>
      <div><span class="wsknee__pi"><?php echo $wsk_svg; ?><path d="M4 9v6M7 7v10M17 7v10M20 9v6M7 12h10"/></svg></span><strong>Γυμναστήριο</strong><span>καθίσματα, προβολές</span></div>
      <div><span class="wsknee__pi"><?php echo $wsk_svg; ?><path d="M3 20l6-10 4 6 3-4 5 8z"/></svg></span><strong>Βουνό</strong><span>ανάβαση και κατάβαση</span></div>
    </div>
    <p class="wsknee__zak">Φορέστε τες σε ζευγάρι – για ισορροπία και στα δύο πόδια.</p>
  </div>
</div></section>

<section class="wsknee__s wsknee__s--bg"><div class="wsknee__v">
  <div class="wsknee__kicker wsknee__c">Εμπειρίες πελατών</div>
  <h2 class="wsknee__h2 wsknee__c">Τι λένε όσοι <em>προπονούνται με αυτές</em></h2>
  <div class="wsknee__grid wsknee__g3">
    <div class="wsknee__k wsknee__k--tekst"><div class="wsknee__kt"><span class="wsknee__zv">★★★★★</span><strong>Προπονούμαι ξανά χωρίς φόβο</strong><p>Χρόνια ταλαιπωριόμουν με τα γόνατά μου και αυτές οι επιγονατίδες έκαναν πραγματική διαφορά. Μπορώ ξανά να προπονούμαι χωρίς συνεχή φόβο για κάθε κίνηση.</p><span class="wsknee__ime"><i class="wsknee__av" aria-hidden="true">Δ</i>Διονύσης Κ.</span></div></div>
    <div class="wsknee__k wsknee__k--tekst"><div class="wsknee__kt"><span class="wsknee__zv">★★★★★</span><strong>Μεγάλη διαφορά στην προπόνηση</strong><p>Μόλις άρχισα να τις φοράω στις προπονήσεις, παρατήρησα μεγάλη διαφορά – περισσότερη σταθερότητα και πολύ μεγαλύτερη αυτοπεποίθηση στην κίνηση.</p><span class="wsknee__ime"><i class="wsknee__av" aria-hidden="true">Γ</i>Γιώργος Π.</span></div></div>
    <div class="wsknee__k wsknee__k--tekst"><div class="wsknee__kt"><span class="wsknee__zv">★★★★★</span><strong>Χωρίς τριβές και ερεθισμούς</strong><p>Τις αγόρασα πριν από έναν υπερμαραθώνιο και έφτασαν μία μέρα πριν. Έκανα πάνω από 100.000 βήματα χωρίς καμία τριβή ή ερεθισμό. Τις συνιστώ σε όποιον τρέχει μεγάλες αποστάσεις.</p><span class="wsknee__ime"><i class="wsknee__av" aria-hidden="true">Ν</i>Νίκος Α.</span></div></div>
  </div>
  <p class="wsknee__zak">Σταθερότητα, άνεση και αυτοπεποίθηση – σε κάθε προπόνηση.</p>
</div></section>

<section class="wsknee__s"><div class="wsknee__v">
  <div class="wsknee__kicker wsknee__c">Νέα γενιά</div>
  <h2 class="wsknee__h2 wsknee__c">Πιο ελαφριές. Πιο διαπνέουσες. <em>Πιο δυνατές.</em></h2>
  <div class="wsknee__dvastolpca">
    <p class="wsknee__p">Η νέα γενιά επιγονατίδων συμπίεσης είναι φτιαγμένη για να προσφέρει ιδανική στήριξη και να συνοδεύει την απόδοσή σας μακροπρόθεσμα. Χάρη στην ελαστικότητα και τη <em>στοχευμένη συμπίεση</em> προσαρμόζονται στις κινήσεις σας – για αβίαστη κινητικότητα και μέγιστη άνεση.</p>
    <p class="wsknee__p">Ο <em>ελαφρύς και ανθεκτικός</em> σχεδιασμός τους ανταποκρίνεται στις απαιτήσεις αθλητών και αθλητριών, διατηρώντας παράλληλα την <em>ελευθερία κινήσεων</em> στην άσκηση. Σε σύγκριση με το παλιότερο μοντέλο, η πλέξη είναι πιο λεπτή, πιο λεία και χωρίς χοντρές ραφές.</p>
  </div>
  <div class="wsknee__grid wsknee__g3 wsknee__galerija3">
    <div class="wsknee__gm"><img src="<?php echo esc_url( $wsk_img . 'noriks-kneesleeve-trcanje-park.webp' ); ?>" alt="Δρομέας με επιγονατίδες συμπίεσης σε γέφυρα" loading="eager" decoding="async"></div>
    <div class="wsknee__gm"><img src="<?php echo esc_url( $wsk_img . 'noriks-kneesleeve-v2-detalji-gr.webp' ); ?>" alt="Λεπτομέρειες: αντιολισθητική σιλικόνη, στήριξη της άρθρωσης, συμπίεση της γάμπας" loading="eager" decoding="async"></div>
    <div class="wsknee__gm"><img src="<?php echo esc_url( $wsk_img . 'noriks-kneesleeve-usporedba-gr.webp' ); ?>" alt="Σύγκριση νέας και παλιάς έκδοσης των επιγονατίδων" loading="eager" decoding="async"></div>
  </div>
  <p class="wsknee__zak">Πιο λεπτή πλέξη, ίδια στήριξη – και πλήρης ελευθερία κινήσεων.</p>
</div></section>

<section class="wsknee__s wsknee__s--bg"><div class="wsknee__v wsknee__dva">
  <div class="wsknee__media wsknee__media--cela"><img src="<?php echo esc_url( $wsk_img . 'noriks-kneesleeve-tablica-velicina-gr.webp' ); ?>" alt="Πίνακας μεγεθών με βάση την περιφέρεια του μηρού" loading="eager" decoding="async"></div>
  <div>
    <div class="wsknee__kicker">Μεγέθη</div>
    <h2 class="wsknee__h2">Νέα μεγέθη για <em>ακόμα καλύτερη εφαρμογή</em></h2>
    <p class="wsknee__p">Ο πίνακας μεγεθών έχει προσαρμοστεί σε μεγαλύτερο εύρος σωματότυπων – ώστε οι επιγονατίδες να εφαρμόζουν σταθερά χωρίς να σφίγγουν. Για το σωστό μέγεθος, μετρήστε την περιφέρεια του μηρού στο πιο φαρδύ σημείο και δείτε τον πίνακα.</p>
    <div class="wsknee__tw"><table class="wsknee__tab"><thead><tr><th>Μέγεθος</th><th>Περιφέρεια μηρού</th></tr></thead><tbody>
      <tr><td>S: 35 – 45 cm</td><td>35 – 45 cm</td></tr>
      <tr><td>M: 46 – 50 cm</td><td>46 – 50 cm</td></tr>
      <tr><td>L: 51 – 57 cm</td><td>51 – 57 cm</td></tr>
      <tr><td>XL: 58 – 63 cm</td><td>58 – 63 cm</td></tr>
      <tr><td>2XL: 64 – 69 cm</td><td>64 – 69 cm</td></tr>
      <tr><td>3XL: 70 – 75 cm</td><td>70 – 75 cm</td></tr>
    </tbody></table></div>
    <p class="wsknee__zak">Ανάμεσα σε δύο μεγέθη; Πάρτε το μικρότερο.</p>
  </div>
</div></section>

<section class="wsknee__s"><div class="wsknee__v">
  <div class="wsknee__kicker wsknee__c">Κριτικές πελατών</div>
  <h2 class="wsknee__h2 wsknee__c">Φωτογραφίες πελατών – <em>σε αληθινή προπόνηση</em></h2>
  <p class="wsknee__p wsknee__c">Οι πελάτες τις φορούν στο γρασίδι, στο στρώμα γυμναστικής και στον δρόμο – δείτε πώς είναι πάνω τους.</p>
  <div class="wsknee__grid wsknee__g3">
    <div class="wsknee__k"><div class="wsknee__km"><img src="<?php echo esc_url( $wsk_img . 'noriks-kneesleeve-kupac-1.webp' ); ?>" alt="Πελάτης φορά μαύρη επιγονατίδα συμπίεσης στο γρασίδι" loading="eager" decoding="async"></div><div class="wsknee__kt"><span class="wsknee__zv">★★★★★</span><p>Μέχρι στιγμής εξαιρετικές – είναι πολύ άνετες και μπορώ να τις φοράω όλη μέρα.</p><span class="wsknee__ime"><i class="wsknee__av" aria-hidden="true">Σ</i>Σοφία Δ.</span></div></div>
    <div class="wsknee__k"><div class="wsknee__km"><img src="<?php echo esc_url( $wsk_img . 'noriks-kneesleeve-kupac-2.webp' ); ?>" alt="Πελάτης με επιγονατίδες συμπίεσης σε στρώμα γυμναστικής" loading="eager" decoding="async"></div><div class="wsknee__kt"><span class="wsknee__zv">★★★★★</span><p>Μου αρέσει πολύ η στήριξη που δίνουν – τρέχω με μεγαλύτερη αυτοπεποίθηση. Φοριούνται πιο εύκολα από το κολάν συμπίεσης.</p><span class="wsknee__ime"><i class="wsknee__av" aria-hidden="true">Α</i>Αλεξάνδρα Δ.</span></div></div>
    <div class="wsknee__k"><div class="wsknee__km"><img src="<?php echo esc_url( $wsk_img . 'noriks-kneesleeve-kupac-3.webp' ); ?>" alt="Πελάτης με επιγονατίδες συμπίεσης και αθλητικά παπούτσια στον δρόμο" loading="eager" decoding="async"></div><div class="wsknee__kt"><span class="wsknee__zv">★★★★★</span><p>Εξαιρετική ποιότητα! Τις φόρεσα σε μεγάλες διαδρομές τρεξίματος και στο γυμναστήριο – εξαιρετική στήριξη στα γόνατα. Τις συνιστώ θερμά.</p><span class="wsknee__ime"><i class="wsknee__av" aria-hidden="true">Μ</i>Μιχάλης Λ.</span></div></div>
  </div>
  <p class="wsknee__zak">Εφαρμόζουν, μένουν στη θέση τους και δείχνουν ωραίες.</p>
</div></section>

<section class="wsknee__s wsknee__s--bg"><div class="wsknee__v">
  <div class="wsknee__kicker wsknee__c">Αληθινοί άνθρωποι, αληθινές προπονήσεις</div>
  <h2 class="wsknee__h2 wsknee__c">Δείτε τες <em>σε κίνηση</em></h2>
  <p class="wsknee__p wsknee__c">Τρέξιμο, διατάσεις, άλματα και μεγάλοι περίπατοι – επιγονατίδες που αλλάζουν τον τρόπο που κινείστε, βήμα βήμα.</p>
  <div class="wsknee__kar">
    <div class="wsknee__km2"><img src="<?php echo esc_url( $wsk_img . 'noriks-kneesleeve-ugc-1.webp' ); ?>" alt="Δρομέας με επιγονατίδες συμπίεσης σε γέφυρα" loading="eager" decoding="async"></div>
    <div class="wsknee__km2"><img src="<?php echo esc_url( $wsk_img . 'noriks-kneesleeve-ugc-2.webp' ); ?>" alt="Αθλητής φορά επιγονατίδα συμπίεσης" loading="eager" decoding="async"></div>
    <div class="wsknee__km2"><img src="<?php echo esc_url( $wsk_img . 'noriks-kneesleeve-ugc-3.webp' ); ?>" alt="Τρέξιμο στο πάρκο με επιγονατίδες συμπίεσης" loading="eager" decoding="async"></div>
    <div class="wsknee__km2"><img src="<?php echo esc_url( $wsk_img . 'noriks-kneesleeve-ugc-4.webp' ); ?>" alt="Άλμα στον στίβο με επιγονατίδες συμπίεσης" loading="eager" decoding="async"></div>
    <div class="wsknee__km2"><img src="<?php echo esc_url( $wsk_img . 'noriks-kneesleeve-ugc-5.webp' ); ?>" alt="Αθλητής με επιγονατίδες συμπίεσης στο ηλιοβασίλεμα" loading="eager" decoding="async"></div>
  </div>
  <p class="wsknee__zak">Δοκιμάστε τες και νιώστε τη διαφορά στην κίνηση.</p>
</div></section>

<section class="wsknee__s npg-s"><?php $npg = array( 'izdelek' => 'NORIKS KneeSleeve', 'barva' => '#d8dc1e' ); include __DIR__ . '/noriks-pogoji.php'; ?></section>
</div>
<style>
.wsknee{color:#1c1c1c;font-family:inherit}
.wsknee__s{padding:72px 0;background:#fff}.wsknee__s.wsknee__s--bg{background:#f6f7dc}
.wsknee__v{width:100%;max-width:1240px;margin:0 auto;padding:0 24px;box-sizing:border-box}
.wsknee__c{text-align:center}
.wsknee__kicker{font-size:12.5px;letter-spacing:1.8px;text-transform:uppercase;color:#5c5e0c;margin:0 0 8px;font-weight:700}
.wsknee__kicker::before{content:"";display:inline-block;width:22px;height:2px;background:#d8dc1e;vertical-align:middle;margin:-2px 10px 0 0;border-radius:2px;box-shadow:0 0 0 1px rgba(92,94,12,.25)}
.wsknee__h2{font-size:clamp(24px,3vw,34px);font-weight:800;line-height:1.2;margin:0 0 18px;color:#1c1c1c}.wsknee__h2 em{font-style:italic;color:#5c5e0c}
.wsknee__p{font-size:15.5px;line-height:1.65;color:#333;margin:0 0 14px}.wsknee__p em{font-style:normal;font-weight:700;color:#1c1c1c}
.wsknee__zak{font-size:16px;font-weight:800;line-height:1.5;margin:18px 0 0}
.wsknee__v>.wsknee__zak{text-align:center}
.wsknee__dva .wsknee__zak{border-left:3px solid #d8dc1e;padding-left:14px}
/* trak */
.wsknee__s.wsknee__traka{padding:40px 0}
.wsknee__tmreza{display:grid;grid-template-columns:repeat(4,1fr);gap:18px}
.wsknee__tk{display:flex;align-items:center;gap:14px;background:#fff;border-radius:16px;padding:22px 18px;box-shadow:0 8px 24px rgba(92,94,12,.12)}
.wsknee__ti{flex:0 0 52px;width:52px;height:52px;border-radius:50%;background:linear-gradient(135deg,#1c1c1c,#3a3a3a);color:#d8dc1e;display:flex;align-items:center;justify-content:center;box-shadow:0 6px 14px rgba(0,0,0,.22)}
.wsknee__tt strong{display:block;font-size:16.5px;font-weight:800;line-height:1.25}.wsknee__tt span{display:block;font-size:13.5px;line-height:1.4;color:#5a5f6b;margin-top:3px}
/* slika + besedilo */
.wsknee__dva{display:grid;grid-template-columns:1fr 1fr;gap:56px;align-items:center}.wsknee__dva--rev>div:first-child{order:2}
.wsknee__media{position:relative;border-radius:16px;overflow:hidden;box-shadow:0 14px 34px rgba(0,0,0,.14);aspect-ratio:4/5;background:#e9e9e9}
.wsknee__media img,.wsknee__media video{width:100%;height:100%;object-fit:cover;display:block}
.wsknee__media--kv{aspect-ratio:1/1;background:#fff}.wsknee__media--kv img{object-fit:contain}
.wsknee__media--cela{aspect-ratio:auto;background:#fff}.wsknee__media--cela img{height:auto;object-fit:contain}
.wsknee__znacka{position:absolute;left:16px;top:16px;background:#d8dc1e;color:#1c1c1c;font-size:12px;font-weight:800;letter-spacing:1px;text-transform:uppercase;padding:7px 12px;border-radius:20px;box-shadow:0 4px 12px rgba(0,0,0,.15)}
.wsknee__kv{list-style:none;margin:4px 0 6px;padding:0}.wsknee__kv li{position:relative;padding-left:32px;margin:0 0 12px;font-size:15.5px;line-height:1.55;list-style:none}
.wsknee__kv li::before{content:"\2713";position:absolute;left:0;top:1px;width:21px;height:21px;border-radius:50%;background:#1c1c1c;color:#d8dc1e;font-size:12px;display:flex;align-items:center;justify-content:center}
.wsknee__kv em{font-style:normal;font-weight:800}
.wsknee__red3{display:grid;grid-template-columns:repeat(3,1fr);gap:12px;margin:8px 0 6px}
.wsknee__red3>div{background:#fff;border-radius:14px;padding:16px 10px;text-align:center;box-shadow:0 6px 18px rgba(0,0,0,.06)}
.wsknee__red3 strong{display:block;font-size:15px}.wsknee__red3>div>span:not(.wsknee__pi){font-size:13px;color:#555}
.wsknee__pi{width:44px;height:44px;border-radius:50%;background:#eef0b4;color:#5c5e0c;display:flex;align-items:center;justify-content:center;margin:0 auto 8px}.wsknee__pi svg{width:22px;height:22px}
/* kartice */
.wsknee__grid{display:grid;gap:22px;margin-top:24px;align-items:stretch}.wsknee__g3{grid-template-columns:repeat(3,1fr)}
.wsknee__k{background:#fff;border-radius:16px;overflow:hidden;display:flex;flex-direction:column;box-shadow:0 8px 22px rgba(0,0,0,.08);transition:transform .2s,box-shadow .2s}
.wsknee__k:hover{transform:translateY(-3px);box-shadow:0 14px 30px rgba(92,94,12,.18)}
.wsknee__km img{width:100%;aspect-ratio:4/5;object-fit:cover;display:block}
.wsknee__kt{padding:20px 22px 22px;flex:1;display:flex;flex-direction:column}.wsknee__kt strong{display:block;font-size:17px;margin:0 0 6px}.wsknee__kt p{margin:0 0 12px;font-size:15.5px;line-height:1.55;color:#333;flex:1}
.wsknee__k--tekst .wsknee__kt{padding:28px 26px}
.wsknee__oz{display:inline-block;align-self:flex-start;background:#d8dc1e;color:#1c1c1c;font-size:13px;font-weight:800;letter-spacing:1px;text-transform:uppercase;padding:5px 10px;border-radius:20px;margin-bottom:10px}
.wsknee__zv{color:#e0a33c;letter-spacing:2px;display:block;margin-bottom:8px}
.wsknee__ime{display:flex;align-items:center;gap:10px;font-weight:700;font-size:14px}
.wsknee__av{flex:0 0 34px;width:34px;height:34px;border-radius:50%;background:#eef0b4;color:#5c5e0c;font-style:normal;font-weight:800;font-size:14px;display:inline-flex;align-items:center;justify-content:center}
/* nova generacija */
.wsknee__dvastolpca{display:grid;grid-template-columns:1fr 1fr;gap:32px;margin-top:6px}
.wsknee__gm{border-radius:16px;overflow:hidden;box-shadow:0 10px 28px rgba(0,0,0,.10)}.wsknee__gm img{width:100%;aspect-ratio:1/1;object-fit:cover;display:block}
/* tabela */
.wsknee__tw{overflow-x:auto;margin:6px 0 4px}.wsknee__tab{width:100%;border-collapse:collapse;background:#fff;border-radius:14px;overflow:hidden;font-size:15px}
.wsknee__tab th,.wsknee__tab td{padding:11px 14px;border-bottom:1px solid #eee;text-align:left}.wsknee__tab th{background:#111!important;color:#fff!important;font-weight:700}
.wsknee__tab tr:nth-child(even) td{background:#fafaf0}
/* karusel */
.wsknee__kar{display:grid;grid-auto-flow:column;grid-auto-columns:calc((100% - 66px)/4);gap:22px;margin-top:24px;overflow-x:auto;scroll-snap-type:x mandatory;scrollbar-width:thin;padding-bottom:8px}
.wsknee__kar>*{scroll-snap-align:start}
.wsknee__km2{border-radius:16px;overflow:hidden;box-shadow:0 10px 26px rgba(0,0,0,.12)}.wsknee__km2 img{width:100%;aspect-ratio:3/4;object-fit:cover;display:block}
@media (max-width:860px){.wsknee__s{padding:46px 0}.wsknee__s.wsknee__traka{padding:30px 0}
.wsknee__dva{grid-template-columns:1fr;gap:24px}.wsknee__dva--rev>div:first-child{order:0}
.wsknee__tmreza{grid-template-columns:1fr 1fr;gap:12px}.wsknee__tk{flex-direction:column;text-align:center;padding:18px 12px;gap:10px}.wsknee__tt strong{font-size:15px}
.wsknee__g3{grid-auto-flow:column;grid-auto-columns:82%;grid-template-columns:none;overflow-x:auto;scroll-snap-type:x mandatory;padding-bottom:6px}.wsknee__g3>*{scroll-snap-align:start}
.wsknee__dvastolpca{grid-template-columns:1fr;gap:0}.wsknee__kar{grid-auto-columns:72%}}
@media (max-width:767px){.wsknee__v{padding:0 16px}}
@media (max-width:420px){.wsknee__red3{grid-template-columns:1fr 1fr 1fr;gap:8px}.wsknee__red3>div{padding:12px 4px}.wsknee__red3 strong{font-size:13.5px}}
</style>
