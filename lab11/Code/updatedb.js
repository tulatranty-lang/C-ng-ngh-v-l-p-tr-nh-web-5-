const mongoose = require('mongoose');

const userSchema = new mongoose.Schema({
    name: String,
    age: Number
});

const user = mongoose.model('user', userSchema);

const updateUser = async () => {
    try {
        await mongoose.connect(
            'mongodb://127.0.0.1:27017/webnhom4'
        );

        const result = await user.updateOne(
            { age: { $gte: 40 } },
            { $set: { name: "quannew" } }
        );

        console.log("Update result:", result);

        const userFind = await user.findOne({
            name: "quannew"
        });

        console.log("Update user:", userFind);
    } catch (err) {
        console.log(err);
    } finally {
        await mongoose.disconnect();
    }
};

updateUser();