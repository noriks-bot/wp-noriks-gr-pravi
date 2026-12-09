<?php
/**
 * 6 izdelkov, prenesenih s HR 3. 12. 2026 (GR): Comfort (tank), UtilityPants, PureTitan, ShapeBody (gordura), Leash, KneeSleeve.
 * Tabele velikosti (zavihek + modal) in cena tave po premeru. Samo barve in velikosti, ki so v dobavi.
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

if ( ! function_exists( 'noriks_port6_tip' ) ) {
	function noriks_port6_tip( $product_id = null ) {
		if ( ! function_exists( 'noriks_is_type' ) ) { return ''; }
		foreach ( array( 'tank', 'utilitypants', 'puretitan', 'gordura', 'leash', 'kneesleeve', 'grandpa', 'straw' ) as $t ) {
			if ( noriks_is_type( $t, $product_id ) ) { return $t; }
		}
		return '';
	}

	function noriks_port6_tabela( $product_id = null ) {
		$t = array(
			'tank' => array(
				'uvod' => 'Επιλέξτε μέγεθος με βάση την <strong>περιφέρεια στήθους</strong> – με μεζούρα στο πιο προεξέχον σημείο του στήθους.',
				'glava' => array( 'Μέγεθος', 'Περιφέρεια στήθους' ),
				'vrstice' => array( array( 'S', '84 – 89 cm' ), array( 'M', '89 – 97 cm' ), array( 'L', '97 – 104 cm' ), array( 'XL', '104 – 112 cm' ), array( '2XL', '112 – 119 cm' ), array( '3XL', '119 – 127 cm' ) ),
				'opomba' => 'Ανάμεσα σε δύο μεγέθη; Για πιο χαλαρή εφαρμογή πάρτε το μεγαλύτερο, για πιο σφιχτή στήριξη το μικρότερο.',
			),
			'kneesleeve' => array(
				'uvod' => 'Επιλέξτε μέγεθος με βάση την <strong>περιφέρεια του μηρού</strong> – μετρήστε την με μεζούρα στο πιο φαρδύ σημείο του μηρού.',
				'glava' => array( 'Μέγεθος', 'Περιφέρεια μηρού' ),
				'vrstice' => array( array( 'S', '35 – 45 cm' ), array( 'M', '46 – 50 cm' ), array( 'L', '51 – 57 cm' ), array( 'XL', '58 – 63 cm' ), array( '2XL', '64 – 69 cm' ), array( '3XL', '70 – 75 cm' ) ),
				'opomba' => 'Ανάμεσα σε δύο μεγέθη; Πάρτε το μικρότερο.',
			),
			'gordura' => array(
				'uvod' => 'Το κορμάκι διατίθεται σε <strong>έξι μεγέθη</strong>, από S έως 3XL.',
				'glava' => array( 'Μέγεθος', 'Νούμερο ρούχων (EU)' ),
				'vrstice' => array( array( 'S', '36 – 38' ), array( 'M', '38 – 40' ), array( 'L', '40 – 42' ), array( 'XL', '42 – 44' ), array( '2XL', '44 – 46' ), array( '3XL', '46 – 48' ) ),
				'opomba' => 'Επιλέξτε το μέγεθος που φοράτε συνήθως.',
			),
			'puretitan' => array(
				'uvod' => 'Το τηγάνι διατίθεται σε τρεις διαμέτρους – επιλέξτε ανάλογα με τον <strong>αριθμό των ατόμων για τα οποία μαγειρεύετε</strong>.',
				'glava' => array( 'Διάμετρος', 'Για ποιον' ),
				'vrstice' => array( array( '26 cm', '3 αυγά · 1–2 μερίδες – για γρήγορο καθημερινό μαγείρεμα' ), array( '28 cm', '5 αυγά · 2–3 μερίδες – η πιο συχνή επιλογή για κάθε μέρα' ), array( '30 cm', '8 αυγά · 3–4 μερίδες – για οικογένεια και μεγαλύτερα γεύματα' ) ),
				'opomba' => '',
			),
			'utilitypants' => array(
				'uvod' => '<strong>Γραμμή: κανονική έως στενή.</strong> Αν είστε ανάμεσα σε δύο μεγέθη, <strong>συνιστούμε το μεγαλύτερο μέγεθος</strong>. Όλες οι μετρήσεις είναι σε cm.',
				'glava' => array( 'Μέγεθος', 'Μέση', 'Γοφοί', 'Ύψος', 'Μήκος', 'Εσωτερικό μήκος ποδιού' ),
				'vrstice' => array( array( 'S', '78–82', '94–98', '170–175', '102', '76,2' ), array( 'M', '82–86', '98–102', '175–180', '104', '77' ), array( 'L', '86–91', '102–107', '180–185', '106', '77,8' ), array( 'XL', '91–96', '107–112', '185–190', '108', '78,6' ), array( '2XL', '96–102', '112–118', '185–190', '110', '79,4' ), array( '3XL', '102–107', '119–125', '190–195', '111', '80,2' ) ),
				'opomba' => '<strong>Μέση:</strong> περιφέρεια στο μέσο της απόστασης ανάμεσα στην κορυφή του οστού της λεκάνης και το κάτω άκρο των πλευρών. <strong>Γοφοί:</strong> στο πιο φαρδύ σημείο, περίπου 4 cm κάτω από το φερμουάρ. <strong>Εσωτερικό μήκος ποδιού:</strong> από τον καβάλο ως τον αστράγαλο (μέτρηση του παντελονιού, όχι του σώματος).',
			),
		);
		$k = noriks_port6_tip( $product_id );
		return isset( $t[ $k ] ) ? $t[ $k ] : array();
	}

	/** PureTitan: cena na kos po premeru => array( redna, array( 1 kos, 2 kosa, 3 kosi ) ). Paket = vsota cen na kos izbranih premerov. */
	function noriks_puretitan_cene() {
		return array(
			'26 cm' => array( 119.99, array( 59.99, 47.99, 41.99 ) ),
			'28 cm' => array( 129.99, array( 64.99, 51.99, 45.99 ) ),
			'30 cm' => array( 139.99, array( 69.99, 55.99, 48.99 ) ),
		);
	}
}
