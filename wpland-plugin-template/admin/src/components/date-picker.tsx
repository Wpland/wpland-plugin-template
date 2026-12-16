import { useState } from "react";
import { Calendar as CalendarIcon } from "lucide-react";
import { Button } from "@/components/ui/button";
import { Calendar } from "@/components/ui/calendar";
import { Popover, PopoverContent, PopoverTrigger } from "@/components/ui/popover";
import { siteLocale } from "@/locale";
import { cn } from "@/lib/utils";

function portalRoot(): HTMLElement | null {
  return document.getElementById("wpland-pt-admin");
}

export function DatePicker({
  value,
  onChange,
  min,
  max,
  clearable,
  className,
}: {
  value?: Date | null;
  onChange: (date: Date | null) => void;
  min?: Date;
  max?: Date;
  clearable?: boolean;
  className?: string;
}) {
  const [open, setOpen] = useState(false);
  const label = value
    ? new Intl.DateTimeFormat(siteLocale().replace("_", "-"), { dateStyle: "medium" }).format(value)
    : "";

  return (
    <div className={cn("flex gap-2", className)}>
      <Popover open={open} onOpenChange={setOpen}>
        <PopoverTrigger asChild>
          <Button type="button" variant="outline" className={cn("w-full justify-start text-start font-normal", !value && "text-[var(--color-muted-foreground)]")}>
            <CalendarIcon className="me-2 h-4 w-4" />
            {label || "Pick a date"}
          </Button>
        </PopoverTrigger>
        <PopoverContent className="w-auto p-0" align="start" container={portalRoot()}>
          <Calendar
            mode="single"
            selected={value ?? undefined}
            onSelect={(d) => {
              onChange(d ?? null);
              setOpen(false);
            }}
            disabled={(date) => {
              if (min && date < min) return true;
              if (max && date > max) return true;
              return false;
            }}
          />
        </PopoverContent>
      </Popover>
      {clearable && value ? (
        <Button type="button" variant="ghost" onClick={() => onChange(null)}>
          Clear
        </Button>
      ) : null}
    </div>
  );
}
