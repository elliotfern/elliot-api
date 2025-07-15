<?php

namespace Domain\ValueObject;

enum UserType: int
{
    case USER = 0;
    case ADMIN = 1;
}
