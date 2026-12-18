<?php

namespace Yearly_Timespan;
use PHPUnit\Framework\TestCase;

use \DateTime;
use \Timespan\Timespan;

class Yearly_Timespan_Test extends TestCase {
	/**
	 * Return a yearly timespan. Used in multiple test-cases.
	 *
	 * @return Yearly_Timespan
	 */
	public function make_yearly_timespan(){
		return new Yearly_Timespan(
			Yearly_Date::createFromFormat( 'd.m', '02.07' ), // start.
			Yearly_Date::createFromFormat( 'd.m', '01.02' ), // end.
			'Wintersemester',
			'Offset-Semester'
		);
	}

	public function test_timespan() {
		$this->assertEquals(1,1);
	}

	public function test_to_query() {
		$span = new Named_Timespan( new DateTime( '2015-02-02' ), new DateTime( '2015-07-06' ) );
		$this->assertEquals( "s <= '2015-07-06' AND t.e >= '2015-02-02'", $span->to_query( 's', 't.e' ) );
		$this->assertEquals( "s <= '2016-01-02' AND e >= '2016-01-01'", $span->to_query( 's', 'e', new DateTime( '2016-01-01' ), new DateTime( '2016-01-02' ) ) );
	}

	public function test_to_query_rejects_unsafe_column() {
		$this->expectException( \InvalidArgumentException::class );
		( new Named_Timespan( new DateTime(), new DateTime() ) )->to_query( "s' OR 1=1 --", 'e' );
	}

	public function test_cast_to_year_int(){
		$yts = $this->make_yearly_timespan();
		$ts  = $yts->cast_to_year( 2018 );
		$this->assertEquals( '2019', $ts->end->format( 'Y' ) );
	}

	public function test_cast_to_year_date(){
		$yts = $this->make_yearly_timespan();
		$ts  = $yts->cast_to_year( new DateTime('2018-01-01') );
		$this->assertEquals( '2017', $ts->start->format( 'Y' ) );
	}

	/**
	 * Check if a Yearly timespan contains a date.
	 *
	 * @return void
	 */
	public function test_contains(){
		$yts = $this->make_yearly_timespan();
		$this->assertEquals( 
			2, 
			$yts->contains_match(\DateTime::createFromFormat( 'd.m.Y', '15.01.2019'))
		);
	}

	/**
	 * Check if a Yearly timespan contains a date.
	 *
	 * @return void
	 */
	public function test_has(){
		$yts = $this->make_yearly_timespan();
		$this->assertEquals( false, $yts->has('date', DateTime::createFromFormat( 'd.m', '15.03' ) ) );
		$this->assertEquals( false, $yts->has('date', DateTime::createFromFormat( 'd.m', '02.02' ) ) );
		$this->assertEquals( true, $yts->has('date', DateTime::createFromFormat( 'd.m', '01.01' ) ) );
		$this->assertEquals( true, $yts->has('name', 'Wintersemester' ) );
		$this->assertEquals( true, $yts->has('type', 'Offset-Semester' ) );
		$this->assertEquals( true, $yts->has('date', 'any' ) );
		$this->assertEquals( true, $yts->has('type', 'any' ) );
		$this->assertEquals( false, $yts->has('name', 'foo' ) );
	}
	

	public function test_overlap(){
		
		$yts = $this->make_yearly_timespan();
		$ts = new Timespan( 
			\DateTime::createFromFormat( 'd.m.Y', '15.01.2019'),
			\DateTime::createFromFormat( 'd.m.Y', '15.02.2019')
		);

		$this->assertEquals(1, $yts->overlaps_match( $yts ));
		$this->assertEquals(2, $yts->overlaps_match( $ts ));
	}
}