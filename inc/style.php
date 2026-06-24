<?php
namespace WPP\Inc;

require_once WPP_DIR_PATH . 'inc/getCSS.php';

// Generate Styles
class WPPStyleGenerator {
	public static $styles = [];

	public static function addStyle( $selector, $styles ) {
		if ( array_key_exists( $selector, self::$styles ) ) {
			self::$styles[ $selector ] = wp_parse_args( self::$styles[ $selector ], $styles );
		} else {
			self::$styles[ $selector ] = $styles;
		}
	}

	public static function renderStyle() {
		$output = '';

		foreach ( self::$styles as $selector => $style ) {
			$new = '';
			foreach ( $style as $property => $value ) {
				if ( $value === '' ) {
					$new .= $property; // helper returns css string as key
				} else {
					$new .= " $property: $value;";
				}
			}
			$output .= "$selector { $new }";
		}

		return $output;
	}
}

class Style {
	public static function generatedStyle( $attributes ) {

		
		$cId               = isset( $attributes['cId'] ) ? (string) $attributes['cId'] : '';
		$className         = isset( $attributes['className'] ) ? (string) $attributes['className'] : '';
		$align             = isset( $attributes['align'] ) ? (string) $attributes['align'] : '';
		$rowGap            = isset( $attributes['rowGap'] ) ? (string) $attributes['rowGap'] : '0px';
		$columnGap         = isset( $attributes['columnGap'] ) ? (string) $attributes['columnGap'] : '0px';
		$textAlign         = isset( $attributes['textAlign'] ) ? (string) $attributes['textAlign'] : 'left';

		$productBG         = $attributes['productBG'] ?? [ 'bgType' => 'solid', 'color' => '#ffffff' ];
		$productBorder     = $attributes['productBorder'] ?? [ 'width' => '0px', 'style' => 'solid', 'color' => '#000', 'radius' => '0px' ];
		$productShadow     = $attributes['productShadow'] ?? [];

		$titleColor        = isset( $attributes['titleColor'] ) ? (string) $attributes['titleColor'] : '';
		$ratingColor       = isset( $attributes['ratingColor'] ) ? (string) $attributes['ratingColor'] : '';
		$priceColor        = isset( $attributes['priceColor'] ) ? (string) $attributes['priceColor'] : '';

		$addToCartColors   = $attributes['addToCartColors'] ?? [ 'color' => '#fff', 'bg' => '#111827' ];
		$onSaleColors      = $attributes['onSaleColors'] ?? [ 'color' => '#fff', 'bg' => '#ef4444' ];

		$titleTypo         = $attributes['titleTypo'] ?? [];
		$priceTypo         = $attributes['priceTypo'] ?? [];
		$addToCartTypo     = $attributes['addToCartTypo'] ?? [];

		// Your new styles tree
		$styles            = $attributes['styles'] ?? [];

		// If cId missing, don't break REST response
		if ( $cId === '' ) {
			return '';
		}

		// ---------- Selectors ----------
		$mainSl             = "#wppPopularProducts-$cId";
		$productSl          = "$mainSl .wppProduct";
		$wrpRecentProductsSl= "$mainSl .wppPopularProducts";

		// ---------- Grid / product styles ----------
		WPPStyleGenerator::addStyle( "$mainSl .wppPopularProducts", [
			'grid-gap' => "$rowGap $columnGap",
		] );

		WPPStyleGenerator::addStyle( "$productSl", [
			'text-align' => $textAlign,
			GetCSS::getBackgroundCSS( $productBG ) => '',
			GetCSS::getBorderCSS( $productBorder ) => '',
			'box-shadow' => GetCSS::getShadowCSS( $productShadow ),
		] );

		WPPStyleGenerator::addStyle( "$productSl .wppProductImg", [
			'border-top-left-radius'  => $productBorder['radius'] ?? '0',
			'border-top-right-radius' => $productBorder['radius'] ?? '0',
		] );

		WPPStyleGenerator::addStyle( "$productSl .productTitle", [
			'color' => $titleColor,
		] );

		WPPStyleGenerator::addStyle( "$productSl .productRating .star-rating span", [
			'color' => $ratingColor,
		] );

		WPPStyleGenerator::addStyle( "$productSl .productPrice", [
			'color' => $priceColor,
		] );

		WPPStyleGenerator::addStyle( "$productSl .productAddToCartArea", [
			'justify-content' => $textAlign,
		] );

		WPPStyleGenerator::addStyle( "$productSl .productAddToCartArea .button", [
			GetCSS::getColorsCSS( $addToCartColors ) => '',
		] );

		WPPStyleGenerator::addStyle( "$productSl .productOnSale", [
			GetCSS::getColorsCSS( $onSaleColors ) => '',
		] );

		// ---------- Wrapper styles (uses the `styles` attribute) ----------
		WPPStyleGenerator::addStyle( "$mainSl", [
			GetCSS::getBackgroundCSS( $styles['bg'] ) => '',
			'border-radius' => GetCSS::getBoxCSS( $styles['radius'] ),

			'margin' => GetCSS::getBoxCSS( $styles['margin'] ),
			'box-shadow' => GetCSS::getMuiltShadowCSS( $styles['shadow'] )
		] );
		WPPStyleGenerator::addStyle( "$wrpRecentProductsSl", [
			'padding' => GetCSS::getBoxCSS( $styles['padding'] ),
		] );

		// ---------- Output ----------
		ob_start();

		// Google font links (safe)
		echo GetCSS::getTypoCSS( '', $titleTypo )['googleFontLink'] ?? '';
		echo GetCSS::getTypoCSS( '', $priceTypo )['googleFontLink'] ?? '';
		echo GetCSS::getTypoCSS( '', $addToCartTypo )['googleFontLink'] ?? '';

		// Typo styles
		echo GetCSS::getTypoCSS( "$productSl .productTitle", $titleTypo )['styles'] ?? '';
		echo GetCSS::getTypoCSS( "$productSl .productPrice", $priceTypo )['styles'] ?? '';
		echo GetCSS::getTypoCSS( "$productSl .productAddToCartArea .button", $addToCartTypo )['styles'] ?? '';

		// Final CSS
		echo wp_kses( WPPStyleGenerator::renderStyle(), [] );

		// Clear styles buffer
		WPPStyleGenerator::$styles = [];

		return ob_get_clean();
	}
}
