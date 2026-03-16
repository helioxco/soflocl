<?php 
namespace EasyElements_Elementor\Pro\TraitSingleton;

trait Singleton {

	protected static $instances = [];

	final public static function get_instance( ...$args ) {
		$called_class = static::class;

		if ( ! isset( self::$instances[ $called_class ] ) ) {
			self::$instances[ $called_class ] = new static( ...$args );
		}

		return self::$instances[ $called_class ];
	}

}
