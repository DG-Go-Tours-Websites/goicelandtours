<?php

namespace Tests\Unit;

use App\Support\Phone;
use Tests\TestCase;

class PhoneSplitTest extends TestCase
{
    public function test_a_single_phone_box_is_split_into_dial_code_and_number(): void
    {
        $this->assertSame(['+353', '871234567'], Phone::split('+353 87 123 4567'));
        $this->assertSame(['+353', '871234567'], Phone::split('00353 87 123 4567'));
        $this->assertSame(['+1', '4155550123'], Phone::split('(415) 555-0123'));
        $this->assertSame(['+1', '4155550123'], Phone::split('1-415-555-0123'));
        // A local number from elsewhere is not guessed.
        $this->assertNull(Phone::split('087 123 4567'));
    }
}
