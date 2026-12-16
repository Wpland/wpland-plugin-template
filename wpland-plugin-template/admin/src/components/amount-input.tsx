import { useMemo, useState } from "react";
import { Input } from "@/components/ui/input";
import { formatNumber, parseNumber } from "@/lib/format";
import { cn } from "@/lib/utils";

export function AmountInput({
  value,
  onChange,
  currency,
  min,
  max,
  placeholder,
  className,
  id,
}: {
  value: number | null;
  onChange: (value: number | null) => void;
  currency?: string;
  min?: number;
  max?: number;
  placeholder?: string;
  className?: string;
  id?: string;
}) {
  const resolvedCurrency = currency ?? window.wplandPtAdmin?.currency ?? "";
  const [raw, setRaw] = useState(value == null ? "" : formatNumber(value));

  const suffix = useMemo(() => (resolvedCurrency ? resolvedCurrency : ""), [resolvedCurrency]);

  return (
    <div className={cn("relative", className)}>
      <Input
        id={id}
        inputMode="decimal"
        dir="ltr"
        className={suffix ? "pe-14" : undefined}
        value={raw}
        placeholder={placeholder}
        onChange={(e) => {
          const next = e.target.value;
          setRaw(next);
          let parsed = parseNumber(next);
          if (parsed != null && min != null && parsed < min) parsed = min;
          if (parsed != null && max != null && parsed > max) parsed = max;
          onChange(parsed);
        }}
        onBlur={() => {
          if (value == null) setRaw("");
          else setRaw(formatNumber(value));
        }}
      />
      {suffix ? <span className="pointer-events-none absolute end-3 top-1/2 -translate-y-1/2 text-xs text-[var(--color-muted-foreground)]">{suffix}</span> : null}
    </div>
  );
}
