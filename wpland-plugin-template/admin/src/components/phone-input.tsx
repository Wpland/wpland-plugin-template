import { Input } from "@/components/ui/input";
import { cn } from "@/lib/utils";

function normalize(value: string): string {
  const hasPlus = value.trim().startsWith("+");
  const digits = value.replace(/\D/g, "");
  return hasPlus ? `+${digits}` : digits;
}

function isValid(value: string): boolean {
  const digits = value.replace(/\D/g, "");
  return digits.length >= 7 && digits.length <= 15;
}

export function PhoneInput({
  value,
  onChange,
  className,
  id,
  placeholder,
}: {
  value: string;
  onChange: (value: string, valid: boolean) => void;
  className?: string;
  id?: string;
  placeholder?: string;
}) {
  return (
    <Input
      id={id}
      dir="ltr"
      inputMode="tel"
      className={cn(className)}
      value={value}
      placeholder={placeholder}
      onChange={(e) => {
        const next = normalize(e.target.value);
        onChange(next, isValid(next));
      }}
    />
  );
}
