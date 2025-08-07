<?php

namespace Leonardofgonzaga\Cents\Handler;

class Cents
{
   private int $amount;

   public function __construct(int $amountInCents = 0)
   {
      $this->amount = $amountInCents;
   }

   public static function fromFloat(float $value): self
   {
      return new self((int) round($value * 100));
   }

   public static function fromString(string $value): self
   {
      $normalized = str_replace(',', '.', $value);
      return self::fromFloat((float) $normalized);
   }

   public function toFloat(): float
   {
      return $this->amount / 100;
   }

   /**
    * Returns the current value of this object
    *
    * @param string $currencyCode The ISO currency code (e.g., "USD", "EUR").
    * @param string $locale The locale code (e.g., "en_US", "de_DE"). (optional)
    * @param bool $removePrefix Removes the currency prefix. (optional)
    * @return float|string Returns the float value of this object or a beautifully formatted currency string.
    */
   public function toFormattedString(string $currencyCode, string $locale = 'en_US', bool $removePrefix = false): float|string
   {
      $value = $this->amount / 100;

      $formatter = new \NumberFormatter($locale, \NumberFormatter::CURRENCY);
      $formattedCurrency = $formatter->formatCurrency($value, $currencyCode);

      if ($removePrefix) {
         $currencySymbol = $formatter->getSymbol(\NumberFormatter::CURRENCY_SYMBOL);
         $formattedCurrency = str_replace($currencySymbol, '', $formattedCurrency);
      }

      return trim($formattedCurrency);
   }

   public function add(Cents $other): self
   {
      return new self($this->amount + $other->amount);
   }

   public function subtract(Cents $other): self
   {
      return new self($this->amount - $other->amount);
   }

   public function multiply(float $factor): self
   {
      return new self((int) round($this->amount * $factor));
   }

   public function divide(float $divisor): self
   {
      if ($divisor == 0.0) {
         throw new \InvalidArgumentException("Divisor não pode ser zero.");
      }
      return new self((int) round($this->amount / $divisor));
   }

   public function equals(Cents $other): bool
   {
      return $this->amount === $other->amount;
   }

   public function greaterThan(Cents $other): bool
   {
      return $this->amount > $other->amount;
   }

   public function lessThan(Cents $other): bool
   {
      return $this->amount < $other->amount;
   }

   public function getAmountInCents(): int
   {
      return $this->amount;
   }
}
