import {useState} from "react";
import {cn} from "@/lib/utils.js";
import {Popover, PopoverContent, PopoverTrigger} from "@/Components/ui/popover.jsx";
import {Button} from "@/Components/ui/button.jsx";
import {Command, CommandEmpty, CommandGroup, CommandInput, CommandItem} from "@/Components/ui/command.jsx";
import {HexColorInput, HexColorPicker} from "react-colorful";
import {ChevronsUpDown} from "lucide-react";

export function ColorPicker({ color, onChange, className }) {
    const [open, setOpen] = useState(false);

    return (
        <div className={cn("flex items-center space-x-2", className)}>
            <Popover open={open} onOpenChange={setOpen}>
                <PopoverTrigger asChild>
                    <Button
                        variant="outline"
                        role="combobox"
                        aria-expanded={open}
                        className="w-[200px] justify-between">
                        <div className="flex items-center gap-2">
                            <div
                                className="w-5 h-5 rounded-full border"
                                style={{ backgroundColor: color }}
                            />
                            <span>{color.toUpperCase()}</span>
                        </div>
                        <ChevronsUpDown className="ml-2 h-4 w-4 shrink-0 opacity-50" />
                    </Button>
                </PopoverTrigger>
                <PopoverContent className="w-auto p-0">
                    <Command>
                        <CommandInput placeholder="Search color..." />
                        <CommandEmpty>No color found.</CommandEmpty>
                        <CommandGroup heading="Color Picker">
                            <div className="p-3">
                                <HexColorPicker color={color} onChange={onChange} />
                                <div className="mt-3 flex items-center gap-2">
                                    <div
                                        className="w-8 h-8 rounded-md border"
                                        style={{ backgroundColor: color }}
                                    />
                                    <HexColorInput
                                        color={color}
                                        onChange={onChange}
                                        prefixed
                                        alpha
                                        className="flex h-9 w-full rounded-md border border-input bg-transparent px-3 py-1 text-sm shadow-sm transition-colors focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-ring"
                                    />
                                </div>
                            </div>
                        </CommandGroup>
                    </Command>
                </PopoverContent>
            </Popover>
        </div>
    );
}
