import { clsx } from "clsx";
import { twMerge } from "tailwind-merge"
import {addDays, differenceInDays, format, subDays} from "date-fns";

export function cn(...inputs) {
  return twMerge(clsx(inputs));
}

export const getYearNow = () => format(new Date(), 'yyyy')
export const getMonthNow = () => format(new Date(), 'MM')
export const dateFormat = (date) => format(new Date(date), 'dd-MM-yyyy')
export const dateFormat2 = (date) => format(new Date(date), 'dd MMM yyyy')
export const dateUsFormat = (date) => format(new Date(date), 'yyyy-MM-dd')
export const dateTimeFormat = (date) => format(new Date(date), 'dd-MM-yyyy HH:mm')
export const dateAddDays = (date, day) => addDays(new Date(date), day)
export const dateMinDays = (date, day) => subDays(new Date(date), day)
export const dateDiffInDays = (startDate, endDate) => differenceInDays(new Date(endDate), new Date(startDate))
export const initialUsername = (name) => {
    const hapusSymbol = name.replace(/[^a-zA-Z0-9\s]/g, '')
    const words = hapusSymbol.split(" ");
    if (words.length === 1) {
        if (words[0].length >= 2) {
            return words[0].charAt(0).toUpperCase() + words[0].charAt(1).toUpperCase();
        }

        return words[0].charAt(0).toUpperCase();
    } else if (words.length > 1) {
        return words[0].charAt(0).toUpperCase() + words[1].charAt(0).toUpperCase();
    }
    return "";
}

export const keyToLabel = (label) => label.replace(/_/g, ' ').replace(/\b\w/g, char => char.toUpperCase());
