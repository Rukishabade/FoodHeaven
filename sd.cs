using System;

namespace halo.src.SessionOne.Relational{
        public static class relational
{
    public static void run()
    {
        int primary = 10;
        int secondary = 20;

        bool isEqual = primary == secondary;
        bool isNotEqual = primary != secondary;
        bool isGreater = primary > secondary;
        bool isLess = primary < secondary;
        bool isLessOrEqual = primary <= secondary;
        bool isGreaterOrEqual = primary >= secondary;

        if (isEqual)



        {
            Console.WriteLine("Inside NOT");

        }

        if (isLess || isGreaterOrEqual)
        {
            Console.WriteLine("Inside OR");
        }

        Console.WriteLine(
            $"(primary) == (secondary) "
            );
    } 
}
}

   