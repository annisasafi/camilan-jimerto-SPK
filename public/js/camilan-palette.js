const paletteNeutral = {
    50: '#FFFDF9',
    100: '#FAF6EF',
    200: '#E9DED2',
    300: '#D8CBBE',
    400: '#A39990',
    500: '#776D64',
    600: '#62574E',
    700: '#55473E',
    800: '#3B2A22',
    900: '#2F211B',
    950: '#241813',
};

const paletteTerracotta = {
    50: '#FFF5F0',
    100: '#FCE4D9',
    200: '#F5C5B1',
    300: '#E99B7C',
    400: '#D77D5A',
    500: '#C7653B',
    600: '#B35432',
    700: '#96452B',
    800: '#713521',
    900: '#3B2A22',
    950: '#2A1D17',
};

const paletteGold = {
    50: '#FFF9E8',
    100: '#FFF1C7',
    200: '#FFE39B',
    300: '#F4D17A',
    400: '#EABB56',
    500: '#E5B45B',
    600: '#D69532',
    700: '#AD6C20',
    800: '#81521D',
    900: '#583817',
    950: '#38230F',
};

const paletteOlive = {
    50: '#F4F6F0',
    100: '#E7ECDE',
    200: '#D2DDC1',
    300: '#B6C59B',
    400: '#91A575',
    500: '#687A52',
    600: '#586A43',
    700: '#465638',
    800: '#37432D',
    900: '#2A3423',
    950: '#1C2418',
};

const paletteOrange = {
    50: '#FFF7E9',
    100: '#FFE8C5',
    200: '#FFD18D',
    300: '#FFB85E',
    400: '#FF9800',
    500: '#F28A00',
    600: '#D76F00',
    700: '#B45812',
    800: '#87431C',
    900: '#5D301B',
    950: '#3B2A22',
};

const paletteBrown = {
    50: '#F7F3EF',
    100: '#EAE0D7',
    200: '#D5C2B2',
    300: '#B99A83',
    400: '#92735E',
    500: '#6E5140',
    600: '#5A4032',
    700: '#493328',
    800: '#3B2A22',
    900: '#2D201A',
    950: '#211712',
};

tailwind.config = {
    darkMode: 'class',
    theme: {
        extend: {
            fontFamily: {
                sans: ['Poppins', 'sans-serif'],
            },
            colors: {
                palette: {
                    cream: '#FAF6EF',
                    brown: '#3B2A22',
                    terracotta: '#C7653B',
                    gold: '#E5B45B',
                    olive: '#687A52',
                    white: '#FFFFFF',
                    orange: '#FF9800',
                    paleYellow: '#FFE39B',
                    peach: '#F7C28B',
                    ivory: '#FFF7E9',
                    coral: '#FF9850',
                },
                brand: paletteTerracotta,
                amber: paletteGold,
                orange: paletteOrange,
                emerald: paletteOlive,
                green: paletteOlive,
                lime: paletteOlive,
                sky: paletteOlive,
                teal: paletteOlive,
                cyan: paletteOlive,
                blue: paletteOlive,
                rose: paletteTerracotta,
                red: paletteTerracotta,
                pink: paletteTerracotta,
                fuchsia: paletteTerracotta,
                violet: paletteBrown,
                purple: paletteBrown,
                indigo: paletteBrown,
                slate: paletteNeutral,
                gray: paletteNeutral,
                yellow: paletteGold,
            },
        },
    },
};
