import {Button} from "@/Components/ui/button";
import {Loader2} from "lucide-react";
import {cn} from "@/lib/utils";

export default function SubmitButton({label, isLoading, className = ""}){

    return (
        <Button type="submit" className={className} disabled={isLoading}>
            {
                isLoading ? (
                    <><Loader2 className="mr-2 h-4 w-4 animate-spin"/>Loading...</>
                ) : (
                    label
                )
            }
        </Button>
    )
}
