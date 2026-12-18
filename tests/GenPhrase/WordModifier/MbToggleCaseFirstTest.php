<?php

class GenPhrase_WordModifier_MbToggleCaseFirstTest extends PHPUnit_Framework_TestCase
{
    public function testModifyCapitalizes()
    {
        $word = 'äbcd';
        $expected = 'Äbcd';

        $randomProvider = $this->getMock('GenPhrase\\Random\\Random');
        $randomProvider
            ->expects($this->once())
            ->method('getElement')
            ->will($this->returnValue(0));
        
        $obj = new GenPhrase\WordModifier\MbToggleCaseFirst($randomProvider);
        $test = $obj->modify($word);
        
        $this->assertEquals($expected, $test);
    }

    public function testModifyLowers()
    {
        $word = 'Äbcd';
        $expected = 'äbcd';

        $randomProvider = $this->getMock('GenPhrase\\Random\\Random');
        $randomProvider
            ->expects($this->once())
            ->method('getElement')
            ->will($this->returnValue(0));

        $obj = new GenPhrase\WordModifier\MbToggleCaseFirst($randomProvider);
        $test = $obj->modify($word);

        $this->assertEquals($expected, $test);
    }

    public function testDefaultWordCountMultiplierIsTwo()
    {
        $obj = new GenPhrase\WordModifier\MbToggleCaseFirst();

        $this->assertSame(2, $obj->getWordCountMultiplier());
    }

    public function testWordCountMultiplierIsTwoWhenProbabilityPoolSizeIsTwo()
    {
        $obj = new GenPhrase\WordModifier\MbToggleCaseFirst(null, 2);

        $this->assertSame(2, $obj->getWordCountMultiplier());
    }

    /**
     * @dataProvider providerNonUniformProbabilityPoolSizes
     */
    public function testWordCountMultiplierIsOneWhenProbabilityPoolSizeIsNotTwo($probabilityPoolSize)
    {
        $obj = new GenPhrase\WordModifier\MbToggleCaseFirst(null, $probabilityPoolSize);

        $this->assertSame(1, $obj->getWordCountMultiplier());
    }

    public function providerNonUniformProbabilityPoolSizes()
    {
        return array(
            array(3),
            array(4),
            array(10),
            array(100),
        );
    }
}