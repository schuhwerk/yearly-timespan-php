<?php
namespace Yearly_Timespan;

Use \Timespan\Timespan;
Use DateTimeInterface;
Use DateTime;

class Named_Timespan extends Timespan {

	public $name;
	public $type;

	/**
	 * Optional extra metadata for custom/legacy callers.
	 * Known fields are declared as first-class properties below.
	 *
	 * @var array|null
	 */
	public $attrs;
	/** @var bool|null */
	public $current;
	/** @var bool|null */
	public $selected;
	/** @var array */
	public $data = array();
	/** @var string|null */
	public $short;
	/** @var string|null */
	public $long;
	/** @var bool|null */
	public $is_current;

	public function set_name( $name ) {
		$this->name = $name;
		return $this;
	}

	public function set_type( $type ) {
		$this->type = $type;
		return $this;
	}

	/**
	 * Overwrites function in parent class
	 *
	 * @return void
	 */
	public function toArray(): array {
		return array_merge(
			parent::toArray(),
			['name' => $this->name,
			'type' => $this->type]
		);
	}

	public static function createFromArray( array $arr ){
		$span = new self(
			new DateTime( $arr['start']),
			new DateTime( $arr['end'] )
		);
		$span->set_name($arr['name']);
		$span->set_type($arr['type']);
		return $span;
	}

	/**
	 * SQL condition for rows whose span (two date columns) overlaps $start to $end.
	 *
	 * @param string                 $start_column Column with the start date (letters, digits, `_` and `.` only).
	 * @param string                 $end_column   Column with the end date (same characters).
	 * @param DateTimeInterface|null $start Default: the start date of this instance.
	 * @param DateTimeInterface|null $end   Default: the end date of this instance.
	 * @return string
	 * @throws \InvalidArgumentException For a column name with other characters.
	 */
	public function to_query( string $start_column, string $end_column, ?DateTimeInterface $start = null, ?DateTimeInterface $end = null ): string {
		foreach ( [ $start_column, $end_column ] as $column ) {
			if ( ! preg_match( '/^[A-Za-z0-9_.]+$/', $column ) ) {
				throw new \InvalidArgumentException( 'Column names may only contain letters, digits, "_" and ".".' );
			}
		}
		$start = ( $start ?? $this->start )->format( 'Y-m-d' );
		$end   = ( $end ?? $this->end )->format( 'Y-m-d' );
		return "$start_column <= '$end' AND $end_column >= '$start'";
	}
}

?>
