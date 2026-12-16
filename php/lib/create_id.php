<?php

class createID {
    public function session(): string {
        return bin2hex(random_bytes(16));
    }
}