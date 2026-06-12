let housework = {}

housework.bedroom = [
'fold your clothes', 'change the bedsheet', 'make your bed', 'wipe the table',
'clean the monitor', 'water the plant', 'organize the closet', 'wipe the floor'
];
housework.bathroom = [
'sweep the floor', 'wash the sink', 'clean the toilet', ' wipe the shower drain',
'mop the floor'
];
housework.kitchen = [
'wipe the stove', 'wash dishes', 'keep pans in cabinet', 'clean the table',
'sweep the floor', 'order the fridge'
];
housework.reception = [
'change the couchsheets', 'clean the shelf', 'wipe the TV', 'sweep floor'
];
//could also be 'parlour' or 'lounge' but i'm not so confident nor familiar.



for(let x = 0; x<8; x++){
console.log(x+1, housework.bedroom[x])
}

//it's gonna show 8 things to do. The x+1 exists for the id not to start with 0.