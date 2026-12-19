<?php
/**
 * Služba, která se napojuje na hooky WordPressu.
 *
 * @package Vvoleman\Core
 */

declare(strict_types=1);

namespace Vvoleman\Core\Contracts;

interface Hookable {

	/**
	 * Zaregistruje akce a filtry. Volá ho jen Plugin::boot().
	 */
	public function register(): void;
}
